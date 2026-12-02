# Touchlog

Touchlog is one interaction: the channel, the person, and what was agreed.

![List of Interaction History records in Touchlog](docs/screenshots/list.svg)

![New Touches form in Touchlog](docs/screenshots/form.svg)

![Pocket view of Touchlog](docs/screenshots/pocket.svg)

Touchlog is the Interaction History for a person in Penang. The only working list in the admin is **Touches**. Records live in `touches`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Touchlog when they need person written down before the day moves on. Touchlog is one interaction: the channel, the person, and what was agreed. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Touches, and add a row. Each row is one interaction history entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Touchlog screens, not a shared mock. The list shows saved rows. The form shows a new touches entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Person, Channel, Date, Agreed.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `person` | string | free value |
| Channel | `channel` | select | call, email, visit, chat |
| Date | `on_date` | date | free value |
| Agreed | `agreed` | text | free value |

- **Person** (`person`) is the string a person fills when they are working in Touchlog. On the Touches screen it is not optional decoration. Example: Person 1.
- **Channel** (`channel`) is the select a person fills when they are working in Touchlog. On the Touches screen it is not optional decoration. Example: call.
- **Date** (`on_date`) is the date a person fills when they are working in Touchlog. On the Touches screen it is not optional decoration. Example: 2026-12-02.
- **Agreed** (`agreed`) is the text a person fills when they are working in Touchlog. On the Touches screen it is not optional decoration. Example: Notes for agreed on record 1..

## Sample entries

| Person | Channel | Date | Agreed |
| --- | --- | --- | --- |
| Person 1 | call | 2026-12-02 | Notes for agreed on record 1. |
| Person 2 | email | 2026-12-03 | Notes for agreed on record 2. |
| Person 3 | visit | 2026-12-04 | Notes for agreed on record 3. |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many touches rows exist.
3. Open **Touches**.
4. Create a row. Start with **Person**.
5. Fill Channel, Date, Agreed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Touchlog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on interaction history.

## Later

- Export the `touches` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Channel** falls due.
- Let two people share one Touchlog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open touches rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

