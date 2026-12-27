# Website forms

The contact, start-a-project and newsletter forms post to `POST /api/contact`.
Each submission is saved to the Inbox; enquiries and briefs also become leads.

A copy is emailed to `ENQUIRY_EMAIL`. Set the `MAIL_*` values in `.env` to actually send it
(`MAIL_MAILER=log` only writes it to `storage/logs`).
