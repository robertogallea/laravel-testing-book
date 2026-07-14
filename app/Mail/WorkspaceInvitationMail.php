<?php

namespace App\Mail;

use App\Enums\WorkspaceRole;
use App\Models\Workspace;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WorkspaceInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Workspace $workspace,
        public WorkspaceRole $role,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invitation to {$this->workspace->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.workspace-invitation',
        );
    }
}
