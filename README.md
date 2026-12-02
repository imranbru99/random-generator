# Pickone

Pickone stores a list you were choosing from, the pick, and the date.

![List of Random Generator records in Pickone](docs/screenshots/list.svg)

![New Picks form in Pickone](docs/screenshots/form.svg)

![Pocket view of Pickone](docs/screenshots/pocket.svg)

Pickone is the Random Generator for a person in Porto. The only working list in the admin is **Picks**. Records live in `random_picks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Pickone when they need list written down before the day moves on. Pickone stores a list you were choosing from, the pick, and the date. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Picks, and add a row. Each row is one random generator entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Pickone screens, not a shared mock. The list shows saved rows. The form shows a new picks entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: List, Options, Picked, Date.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| List | `list_name` | string | free value |
| Options | `options` | text | free value |
| Picked | `picked` | string | free value |
| Date | `on_date` | date | free value |

- **List** (`list_name`) is the string a person fills when they are working in Pickone. On the Picks screen it is not optional decoration. Example: List 1.
- **Options** (`options`) is the text a person fills when they are working in Pickone. On the Picks screen it is not optional decoration. Example: Notes for options on record 1..
- **Picked** (`picked`) is the string a person fills when they are working in Pickone. On the Picks screen it is not optional decoration. Example: Picked 1.
- **Date** (`on_date`) is the date a person fills when they are working in Pickone. On the Picks screen it is not optional decoration. Example: 2026-12-02.

## Three saved records

| List | Options | Picked | Date |
| --- | --- | --- | --- |
| List 1 | Notes for options on record 1. | Picked 1 | 2026-12-02 |
| List 2 | Notes for options on record 2. | Picked 2 | 2026-12-03 |
| List 3 | Notes for options on record 3. | Picked 3 | 2026-12-04 |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many picks rows exist.
3. Open **Picks**.
4. Create a row. Start with **List**.
5. Fill Options, Picked, Date.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Pickone does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on random generator.

## What ships next

- Export the `random_picks` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Options** falls due.
- Let two people share one Pickone login without overwriting each other's last edit.
- Add a quiet weekly email that lists open picks rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

