# TODO meer info

* Simpele API voor ophalen van data.
* Zet `synchronised_at` op now() bij ophalen.
* Maak terugkoppeling richting registrant mogelijk.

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
    "registration": "GPG MESSAGE",
    "keyid_client": "x25519 pubkey fingerprint",
    "keyid_server": "GnuPG pubkey fingerprint",
    "synchronised_at": "ISO 8601 DateTime"
}
```

POST `/notification`

Verwacht:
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
