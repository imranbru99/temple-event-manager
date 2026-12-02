# Mandirdesk

Mandirdesk schedules a temple program, the hall, the priest on duty, and the crowd the gate expects.

![List in Mandirdesk](docs/screenshots/list.svg)

![Form in Mandirdesk](docs/screenshots/form.svg)

![Pocket view of Mandirdesk](docs/screenshots/pocket.svg)

Mandirdesk is a Hinduism desk for **Temple Event Manager**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Events** and **Families**.

## December 2026

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Mandirdesk, that week is not a banner. You open **Events** and write **Program** while the date is still true. Mandirdesk schedules a temple program, the hall, the priest on duty, and the crowd the gate expects.

## How it looks

The three pictures are this product. The list shows saved events rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Program | `program_name` | string | written by the steward |
| When | `meets_on` | datetime | written by the steward |
| Hall | `hall_name` | string | written by the steward |
| Priest | `priest_name` | string | written by the steward |
| Expected | `expected` | int | written by the steward |
| Confirmed | `confirmed` | bool | written by the steward |
| Plan | `plan` | text | written by the steward |

**Program.** On the Events form this is the string a steward fills for Mandirdesk. A saved example from the seeder looks like: Program 1.

**When.** On the Events form this is the datetime a steward fills for Mandirdesk. A saved example from the seeder looks like: 2026-12-02 07:30.

**Hall.** On the Events form this is the string a steward fills for Mandirdesk. A saved example from the seeder looks like: Hall 1.

**Priest.** On the Events form this is the string a steward fills for Mandirdesk. A saved example from the seeder looks like: Priest 1.

**Expected.** On the Events form this is the int a steward fills for Mandirdesk. A saved example from the seeder looks like: 3.

**Confirmed.** On the Events form this is the bool a steward fills for Mandirdesk. A saved example from the seeder looks like: yes.

**Plan.** On the Events form this is the text a steward fills for Mandirdesk. A saved example from the seeder looks like: Notes for plan on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Program | When | Hall | Priest | Expected | Confirmed | Plan |
| --- | --- | --- | --- | --- | --- | --- |
| Program 1 | 2026-12-02 07:30 | Hall 1 | Priest 1 | 3 | yes | Notes for plan on record 1. |
| Program 2 | 2026-12-03 08:30 | Hall 2 | Priest 2 | 7 | no | Notes for plan on record 2. |
| Program 3 | 2026-12-04 09:30 | Hall 3 | Priest 3 | 11 | yes | Notes for plan on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Events can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts events rows and families.
3. Open **Events**. Edit a seeded row or create one.
4. Fill Program, When, Hall, Priest, Expected, Confirmed, Plan.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Mandirdesk does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `temple_events` when a household asks for its own copy.
- Remind stewards the day before a dated **When** falls due.
- Let two people edit the same Mandirdesk row without overwriting each other’s last note.
- Keep a weekly digest that lists open events rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

