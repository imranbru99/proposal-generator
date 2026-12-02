# Proposaldesk

Proposaldesk drafts a proposal: the client, the offer, the price, and a sent flag.

![List of Proposal Generator records in Proposaldesk](docs/screenshots/list.svg)

![New Proposals form in Proposaldesk](docs/screenshots/form.svg)

![Pocket view of Proposaldesk](docs/screenshots/pocket.svg)

Proposaldesk is the Proposal Generator for a person in Montreal. The only working list in the admin is **Proposals**. Records live in `proposal_drafts`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Proposaldesk when they need client written down before the day moves on. Proposaldesk drafts a proposal: the client, the offer, the price, and a sent flag. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Proposals, and add a row. Each row is one proposal generator entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Proposaldesk screens, not a shared mock. The list shows saved rows. The form shows a new proposals entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Client, Offer, Price, Sent.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Client | `client` | string | free value |
| Offer | `offer` | string | free value |
| Price | `price` | decimal | free value |
| Sent | `sent` | bool | free value |

- **Client** (`client`) is the string a person fills when they are working in Proposaldesk. On the Proposals screen it is not optional decoration. Example: Client 1.
- **Offer** (`offer`) is the string a person fills when they are working in Proposaldesk. On the Proposals screen it is not optional decoration. Example: Offer 1.
- **Price** (`price`) is the decimal a person fills when they are working in Proposaldesk. On the Proposals screen it is not optional decoration. Example: 18.50.
- **Sent** (`sent`) is the bool a person fills when they are working in Proposaldesk. On the Proposals screen it is not optional decoration. Example: yes.

## Sample entries

| Client | Offer | Price | Sent |
| --- | --- | --- | --- |
| Client 1 | Offer 1 | 18.50 | yes |
| Client 2 | Offer 2 | 36.50 | no |
| Client 3 | Offer 3 | 54.50 | yes |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many proposals rows exist.
3. Open **Proposals**.
4. Create a row. Start with **Client**.
5. Fill Offer, Price, Sent.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Proposaldesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on proposal generator.

## Later

- Export the `proposal_drafts` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **Offer** falls due.
- Let two people share one Proposaldesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open proposals rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

