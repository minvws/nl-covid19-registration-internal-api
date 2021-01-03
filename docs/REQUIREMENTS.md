# TODO meer info

* Simpele API voor ophalen van data.
* Zet `synchronised_at` na goedkeuring.
* Maak terugkoppeling richting registrant mogelijk.
* Kan administrator gebruikers toevoegen.

## Apache setup

* Client cert authentication nodig
* API controleert de `SSL_CLIENT_S_DN`

## API

GET `/vaccinations`

Geeft een json array van id nummers.

GET `/vaccinations/synchronised`

Geeft een json array van id nummers van reeds gesynchroniseerde data.

GET `/vaccination/{id}`

Geeft een json object in de vorm:
```json
{
    "registration": "CMS S/MIME MESSAGE",
    "keyid_client": "x25519 pubkey fingerprint",
    "keyid_server": "RSA certificate fingerprint",
    "synchronised_at": "ISO 8601 DateTime"
}
```

GET `/random/vaccination`

Geeft een random ongesynct json object in de vorm:
```json
{
    "registration": "CMS S/MIME MESSAGE",
    "keyid_client": "x25519 pubkey fingerprint",
    "keyid_server": "RSA certificate fingerprint",
    "synchronised_at": "ISO 8601 DateTime"
}
```

POST `/mark/{id}`

Zet de synchronised_at time en geeft als antwoord:
```json
{
    "success": true
}
```

POST `/notification`

Verwachte input:
```json
{
    "registrant": "email@domain.tld",
    "datetime": "ISO 8601 DateTime",
    "message": "Freeform text"
}
```

Antwoord:
```json
{
    "success": true
}
```

POST `/administrator`

Verwachte input:
```json
{
    "email": "email@domain.tld",
    "name": "Full name or other unique (entry terminal visible) identifier"
}
```
Antwoord:
```json
{
    "initial_password": "Randomly generated password",
    "otp_url": "Two-factor QR code URL"
}
```
GET `/vaccinations/count`

Geeft een integer, eg `42`

GET `/vaccinations/synchronised/count`

Geeft een integer, eg `1337`
