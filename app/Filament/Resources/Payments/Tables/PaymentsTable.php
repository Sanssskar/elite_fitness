<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Mail\PaymentStatusMail;
use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->weight('bold'),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('phone')->toggleable(),
                TextColumn::make('plan_name')->label('Plan'),
                TextColumn::make('amount')->prefix(fn (Payment $record) => $record->currency . ' '),
                TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                    Payment::APPROVED => 'success',
                    Payment::REJECTED => 'danger',
                    default => 'warning',
                }),
                TextColumn::make('start_date')->date()->placeholder('—'),
                TextColumn::make('end_date')->date()->placeholder('—'),
                TextColumn::make('created_at')->label('Received')->since()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options([
                    Payment::PENDING => 'Pending',
                    Payment::APPROVED => 'Approved',
                    Payment::REJECTED => 'Rejected',
                ]),
            ])
            ->recordActions([
                Action::make('receipt')
                    ->label('Receipt')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(fn (Payment $record) => Storage::disk('local')->download($record->receipt_path)),

                Action::make('approve')
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->visible(fn (Payment $record) => $record->status === Payment::PENDING)
                    ->schema([
                        DatePicker::make('start_date')->required()->default(today()),
                        DatePicker::make('end_date')->required()->afterOrEqual('start_date'),
                    ])
                    ->action(function (Payment $record, array $data) {
                        $record->update([...$data, 'status' => Payment::APPROVED]);
                        self::notifyPayer($record);
                    }),

                Action::make('reject')
                    ->color('danger')
                    ->icon('heroicon-o-x-mark')
                    ->visible(fn (Payment $record) => $record->status === Payment::PENDING)
                    ->schema([
                        Textarea::make('reject_reason')->label('Reason (sent to the payer)')->required()->maxLength(500),
                    ])
                    ->action(function (Payment $record, array $data) {
                        $record->update([...$data, 'status' => Payment::REJECTED]);
                        self::notifyPayer($record);
                    }),

                DeleteAction::make()
                    ->visible(fn (Payment $record) => $record->status === Payment::REJECTED),
            ]);
    }

    private static function notifyPayer(Payment $payment): void
    {
        try {
            Mail::to($payment->email)->send(new PaymentStatusMail($payment));
            Notification::make()->title('Saved and email sent')->success()->send();
        } catch (\Throwable $e) {
            Log::error('Payment mail failed: ' . $e->getMessage(), ['payment_id' => $payment->id]);
            Notification::make()->title('Saved, but the email failed')->warning()->send();
        }
    }
}
