<?php

namespace App\Services;

use App\Mail\BillingNotificationMail;
use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public static function notify(
        int $userId,
        string $type,
        string $title,
        string $body,
        ?string $actionUrl = null
    ): AppNotification {
        return AppNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'action_url' => $actionUrl,
            'is_read' => false,
        ]);
    }

    /**
     * Dispatch in-app notification and optionally an actual transactional email via configured mailer.
     * Never claims an email succeeded unless Mail::send completes without throwing on a real transport.
     *
     * @return array{notification: AppNotification|null, email_sent: bool, email_status: string}
     */
    public static function dispatchBillingNotice(
        User $recipient,
        string $type,
        string $title,
        string $body,
        ?string $actionUrl = null,
        array $summaryRows = [],
        ?string $paymentInstructions = null,
        bool $sendInApp = true,
        bool $sendEmail = false
    ): array {
        $notification = null;
        if ($sendInApp) {
            $notification = static::notify($recipient->id, $type, $title, $body, $actionUrl);
        }

        $emailSent = false;
        $emailStatus = 'skipped';

        if ($sendEmail && !empty($recipient->email)) {
            $mailer = (string) config('mail.default', 'log');
            if (in_array($mailer, ['log', 'array'], true)) {
                $emailStatus = 'mailer_not_configured';
            } else {
                try {
                    $fullActionUrl = $actionUrl
                        ? (str_starts_with($actionUrl, 'http') ? $actionUrl : rtrim((string) config('app.url'), '/') . $actionUrl)
                        : null;

                    Mail::to($recipient->email)->send(new BillingNotificationMail(
                        subjectLine: 'QuickStay Notice — ' . $title,
                        recipientName: $recipient->name,
                        headline: $title,
                        messageBody: $body,
                        summaryRows: $summaryRows,
                        paymentInstructions: $paymentInstructions,
                        actionUrl: $fullActionUrl,
                        actionLabel: 'View Statement & Pay in QuickStay'
                    ));

                    $emailSent = true;
                    $emailStatus = 'sent';
                } catch (\Throwable $e) {
                    $emailStatus = 'failed: ' . $e->getMessage();
                    Log::warning('QuickStay email notification delivery failed', [
                        'user_id' => $recipient->id,
                        'email' => $recipient->email,
                        'title' => $title,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        return [
            'notification' => $notification,
            'email_sent' => $emailSent,
            'email_status' => $emailStatus,
        ];
    }
}
