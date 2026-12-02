# Carevestry

Carevestry keeps a pastoral conversation discreet: the date, the theme, and the next meeting, without turning the church into a clinic.

![List in Carevestry](docs/screenshots/list.svg)

![Form in Carevestry](docs/screenshots/form.svg)

![Pocket view of Carevestry](docs/screenshots/pocket.svg)

Carevestry is a Christianity desk for **Christian Counseling Notes**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Care** and **Households**.

## The practice

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Carevestry, that week is not a banner. You open **Care** and write **Theme** while the date is still true. Carevestry keeps a pastoral conversation discreet: the date, the theme, and the next meeting, without turning the church into a clinic.

## Visuals

The three pictures are this product. The list shows saved care rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Theme | `theme_word` | string | written by the steward |
| Met | `met_on` | date | written by the steward |
| Next meeting | `next_on` | date | written by the steward |
| Listener | `counselor` | string | written by the steward |
| Confidential | `confidential` | bool | written by the steward |
| Session | `session_no` | int | written by the steward |
| Pastoral note | `care_note` | text | written by the steward |

**Theme.** On the Care form this is the string a steward fills for Carevestry. A saved example from the seeder looks like: Theme 1.

**Met.** On the Care form this is the date a steward fills for Carevestry. A saved example from the seeder looks like: 2026-12-02.

**Next meeting.** On the Care form this is the date a steward fills for Carevestry. A saved example from the seeder looks like: 2026-12-02.

**Listener.** On the Care form this is the string a steward fills for Carevestry. A saved example from the seeder looks like: Listener 1.

**Confidential.** On the Care form this is the bool a steward fills for Carevestry. A saved example from the seeder looks like: yes.

**Session.** On the Care form this is the int a steward fills for Carevestry. A saved example from the seeder looks like: 3.

**Pastoral note.** On the Care form this is the text a steward fills for Carevestry. A saved example from the seeder looks like: Notes for pastoral note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Theme | Met | Next meeting | Listener | Confidential | Session | Pastoral note |
| --- | --- | --- | --- | --- | --- | --- |
| Theme 1 | 2026-12-02 | 2026-12-02 | Listener 1 | yes | 3 | Notes for pastoral note on record 1. |
| Theme 2 | 2026-12-03 | 2026-12-03 | Listener 2 | no | 7 | Notes for pastoral note on record 2. |
| Theme 3 | 2026-12-04 | 2026-12-04 | Listener 3 | yes | 11 | Notes for pastoral note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Care can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts care rows and households.
3. Open **Care**. Edit a seeded row or create one.
4. Fill Theme, Met, Next meeting, Listener, Confidential, Session, Pastoral note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Carevestry does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `care_notes` when a household asks for its own copy.
- Remind stewards the day before a dated **Met** falls due.
- Let two people edit the same Carevestry row without overwriting each other’s last note.
- Keep a weekly digest that lists open care rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

