# Yomtovcount

Yomtovcount watches the next yom tov, the candle-lighting city, and what is still not cooked or learned.

![List in Yomtovcount](docs/screenshots/list.svg)

![Form in Yomtovcount](docs/screenshots/form.svg)

![Pocket view of Yomtovcount](docs/screenshots/pocket.svg)

Yomtovcount is a Judaism desk for **Holiday Countdown**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Countdown** and **Households**.

## The practice

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Yomtovcount, that week is not a banner. You open **Countdown** and write **Festival** while the date is still true. Yomtovcount watches the next yom tov, the candle-lighting city, and what is still not cooked or learned.

## Visuals

The three pictures are this product. The list shows saved countdown rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Festival | `festival_name` | string | written by the steward |
| Starts | `starts_on` | date | written by the steward |
| Candle city | `city_name` | string | written by the steward |
| Days left | `days_left` | int | written by the steward |
| Ready | `ready` | bool | written by the steward |
| Still to cook | `menu_gap` | string | written by the steward |
| Preparation | `prep` | text | written by the steward |

**Festival.** On the Countdown form this is the string a steward fills for Yomtovcount. A saved example from the seeder looks like: Festival 1.

**Starts.** On the Countdown form this is the date a steward fills for Yomtovcount. A saved example from the seeder looks like: 2026-12-02.

**Candle city.** On the Countdown form this is the string a steward fills for Yomtovcount. A saved example from the seeder looks like: Candle city 1.

**Days left.** On the Countdown form this is the int a steward fills for Yomtovcount. A saved example from the seeder looks like: 3.

**Ready.** On the Countdown form this is the bool a steward fills for Yomtovcount. A saved example from the seeder looks like: yes.

**Still to cook.** On the Countdown form this is the string a steward fills for Yomtovcount. A saved example from the seeder looks like: Still to cook 1.

**Preparation.** On the Countdown form this is the text a steward fills for Yomtovcount. A saved example from the seeder looks like: Notes for preparation on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Festival | Starts | Candle city | Days left | Ready | Still to cook | Preparation |
| --- | --- | --- | --- | --- | --- | --- |
| Festival 1 | 2026-12-02 | Candle city 1 | 3 | yes | Still to cook 1 | Notes for preparation on record 1. |
| Festival 2 | 2026-12-03 | Candle city 2 | 7 | no | Still to cook 2 | Notes for preparation on record 2. |
| Festival 3 | 2026-12-04 | Candle city 3 | 11 | yes | Still to cook 3 | Notes for preparation on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Countdown can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts countdown rows and households.
3. Open **Countdown**. Edit a seeded row or create one.
4. Fill Festival, Starts, Candle city, Days left, Ready, Still to cook, Preparation.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Yomtovcount does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `yom_tov_watches` when a household asks for its own copy.
- Remind stewards the day before a dated **Starts** falls due.
- Let two people edit the same Yomtovcount row without overwriting each other’s last note.
- Keep a weekly digest that lists open countdown rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

