# BillSaaS - Sąskaitų ir Pasiūlymų Valdymo Sistema

Moderni sistema freelanceriams ir mažoms įmonėms, skirta kurti sąskaitas faktūras, komercinius pasiūlymus ir valdyti klientus.

## 🚀 Funkcionalumas

- **Sąskaitos Vertimai**: Profesionalios PDF sąskaitos su pasirenkamais šablonais (Modernus, Korporatyvinis, Minimalistinis).
- **Pasiūlymai**: Komercinių pasiūlymų kūrimas ir konvertavimas į sąskaitas vienu paspaudimu.  
- **Klientų Valdymas**: Kaupkite klientų duomenų bazę.
- **Kliento Portalas**: Viešos nuorodos klientams peržiūrėti ir atsisiųsti sąskaitas/pasiūlymus be prisijungimo.
- **Prenumeratos**: Skirtingi planai (Free, Pro, Business) su apribojimais sąskaitų skaičiui ir funkcijoms.
- **Admin Panelė**: Vartotojų ir planų valdymas.

## 🛠 Technologijos

- **Laravel 10+**
- **Livewire 3**
- **TailwindCSS**
- **SQLite** (duomenų bazei)
- **DomPDF** (PDF generavimui)

## 🚀 Pradžia (Getting Started)

Norint paleisti projektą savo kompiuteryje, sekite šiuos žingsnius.

### Reikalavimai

Prieš pradedant įsitikinkite, kad turite įdiegtus:
- [PHP 8.2+](https://www.php.net/downloads)
- [Composer](https://getcomposer.org/)
- [Node.js ir NPM](https://nodejs.org/)

## 📦 Diegimas ir Paleidimas

1.  **Nukopijuokite aplinkos failą:**
    ```bash
    cp .env.example .env
    ```
    (Standartiškai sukonfigūruota naudoti `SQLite`, todėl nereikia papildomos DB konfigūracijos).

2.  **Įdiekite bibliotekas:**
    ```bash
    composer install
    npm install
    ```

3.  **Sugeneruokite raktą:**
    ```bash
    php artisan key:generate
    ```

4.  **Paruoškite duomenų bazę:**
    ```bash
    touch database/database.sqlite
    php artisan migrate --seed
    ```

5.  **Paleiskite serverius:**
    Komandinėje eilutėje (terminale):
    ```bash
    npm run dev
    ```
    Kitame terminalo lange:
    ```bash
    php artisan serve
    ```

Svetainė bus pasiekiama adresu: [http://127.0.0.1:8000](http://127.0.0.1:8000)

## 🔑 Prisijungimo Duomenys (Demo)

**Vartotojas:**
- Email: `test@example.com`
- Password: `password`

**Admin Prieiga:**
Norint tapti administratoriumi, duomenų bazėje lentelėje `users` nustatykite `is_admin` į `1` (tai padaryta demo vartotojui).
Admin panelė: `/admin/users`

## 💳 Mokėjimų Integracija (Stripe)

Planų peržiūra: `/subscription/plans`

### Demo Režimas (Pagal nutylėjimą)
Jei `.env` faile nėra suvesti Stripe raktai, sistema automatiškai veikia **"Demo" režimu**. Tai reiškia:
- Mygtukas rodo "Atnaujinti (Demo)".
- Paspaudus, planas pakeičiamas iš karto be mokėjimo.
- Tai puikiai tinka testavimui.

### 🔌 Kaip Įjungti Tikrus Mokėjimus
Norint, kad veiktų tikri mokėjimai, reikia:
1.  Užsiregistruoti [Stripe.com](https://stripe.com).
2.  Gauti "Developer Keys" (Publishable Key ir Secret Key).
3.  Atsidaryti `.env` failą (jis yra projekto pagrindiniame aplanke) ir pridėti šias eilutes:

```env
STRIPE_KEY=pk_test_jusu_kodas_cia
STRIPE_SECRET=sk_test_jusu_kodas_cia
STRIPE_WEBHOOK_SECRET=whsec_jusu_kodas_cia
```

Kai tik šie raktai bus įrašyti ir failas išsaugotas, **"Demo" režimas išsijungs automatiškai** ir vartotojai bus nukreipiami į Stripe mokėjimo puslapį.
