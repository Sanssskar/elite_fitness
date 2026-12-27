<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Website Content';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?int $navigationSort = 6;

    protected static ?string $title = 'Site Settings';

    protected string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::current();

        $this->form->fill([
            'address' => $settings->address,
            'days_label' => $settings->days_label,
            'opening_time' => optional($settings->opening_time)->format('H:i'),
            'closing_time' => optional($settings->closing_time)->format('H:i'),
            'closed_note' => $settings->closed_note,
            'payment_qr' => $settings->payment_qr,
            'phones' => $settings->phones
                ->map(fn (\App\Models\SiteSettingPhone $phone) => ['phone_number' => $phone->phone_number])
                ->toArray(),
            'emails' => $settings->emails
                ->map(fn (\App\Models\SiteSettingEmail $email) => ['email' => $email->email])
                ->toArray(),
            'socials' => $settings->socials
                ->map(fn (\App\Models\SiteSettingSocial $social) => [
                    'platform' => $social->platform,
                    'url' => $social->url,
                ])
                ->toArray(),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contact Details')
                    ->description('Phone numbers and email addresses shown in the footer and contact page.')
                    ->schema([
                        Repeater::make('phones')
                            ->label('Phone Numbers')
                            ->schema([
                                TextInput::make('phone_number')
                                    ->label('Phone Number')
                                    ->tel()
                                    ->required()
                                    ->maxLength(50),
                            ])
                            ->addActionLabel('Add Phone Number')
                            ->defaultItems(0)
                            ->reorderable(false)
                            ->columnSpanFull(),

                        Repeater::make('emails')
                            ->label('Email Addresses')
                            ->schema([
                                TextInput::make('email')
                                    ->label('Email')
                                    ->email()
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->addActionLabel('Add Email Address')
                            ->defaultItems(0)
                            ->reorderable(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Location & Hours')
                    ->description('Studio address and opening hours, shown in the footer and on the Contact page.')
                    ->schema([
                        Textarea::make('address')
                            ->label('Address')
                            ->rows(2)
                            ->placeholder('e.g. 123 Wellness Avenue, Dharan, Nepal')
                            ->columnSpanFull(),

                        TextInput::make('days_label')
                            ->label('Days')
                            ->placeholder('e.g. Mon – Sat'),

                        TimePicker::make('opening_time')
                            ->label('Opening Time')
                            ->seconds(false),

                        TimePicker::make('closing_time')
                            ->label('Closing Time')
                            ->seconds(false),

                        TextInput::make('closed_note')
                            ->label('Closed Note')
                            ->placeholder('e.g. Sunday: Closed')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),

                Section::make('Payment QR')
                    ->description('Shown on the payment page. Payment stays off until a QR is uploaded.')
                    ->schema([
                        FileUpload::make('payment_qr')
                            ->label('QR image')
                            ->image()
                            ->disk('public')
                            ->directory('payment-qr')
                            ->visibility('public')
                            ->maxSize(2048),
                    ]),

                Section::make('Social Links')
                    ->description('Facebook, Instagram, or any other profile links shown in the footer.')
                    ->schema([
                        Repeater::make('socials')
                            ->schema([
                                Select::make('platform')
                                    ->options([
                                        'facebook' => 'Facebook',
                                        'instagram' => 'Instagram',
                                        'youtube' => 'YouTube',
                                        'tiktok' => 'TikTok',
                                        'whatsapp' => 'WhatsApp',
                                        'twitter' => 'Twitter / X',
                                        'linkedin' => 'LinkedIn',
                                        'website' => 'Website',
                                    ])
                                    ->required()
                                    ->native(false)
                                    ->searchable(),

                                TextInput::make('url')
                                    ->label('Profile URL')
                                    ->url()
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->columns(2)
                            ->addActionLabel('Add Social Link')
                            ->itemLabel(fn (array $state): ?string => $state['platform'] ?? null)
                            ->collapsible()
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $settings = SiteSetting::current();

        $settings->update([
            'address' => $state['address'] ?? null,
            'days_label' => $state['days_label'] ?? null,
            'opening_time' => $state['opening_time'] ?? null,
            'closing_time' => $state['closing_time'] ?? null,
            'closed_note' => $state['closed_note'] ?? null,
            'payment_qr' => $state['payment_qr'] ?? null,
        ]);

        $settings->phones()->delete();
        foreach (($state['phones'] ?? []) as $index => $phone) {
            $settings->phones()->create([
                'phone_number' => $phone['phone_number'],
                'sort_order' => $index,
            ]);
        }

        $settings->emails()->delete();
        foreach (($state['emails'] ?? []) as $index => $email) {
            $settings->emails()->create([
                'email' => $email['email'],
                'sort_order' => $index,
            ]);
        }

        $settings->socials()->delete();
        foreach (($state['socials'] ?? []) as $index => $social) {
            $settings->socials()->create([
                'platform' => $social['platform'],
                'url' => $social['url'],
                'sort_order' => $index,
            ]);
        }

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }
}
