# Api documentation

## Account jobs

#### GET /user/account_jobs
Available for: zeiko

Retrieves a random account job that is not yet resolved and not failed.

Returns a `404` if the job was not found.

Response on found job:

```
{
  "id": "508939c9-eb69-4ebb-8578-dd339e16f3cf",
  "created_at": "2023-01-19T07:49:52.000000Z",
  "email": "brba@brba.nl",
  "user_table": "administrators",
  "job_type": "reset_credentials"
}
```

#### POST /user/account_jobs
Available for: zeiko

Resolve an account job.

Request body:

```
{
  "id": <job id to resolve>,
  "failed": <true if job failed, false if job succeeded>
}
```

Returns a `422` on validation failure.

Returns a `404` if the job was not found.

Returns account job properties on success:

```
{
  "id": "508939c9-eb69-4ebb-8578-dd339e16f3cf",
  "created_at": "2023-01-19T07:49:52.000000Z",
  "updated_at": "2023-01-19T07:51:36.000000Z",
  "email": "brba@brba.nl",
  "response_data": {
    "status": "Accepted by foo@foo.foo"
  },
  "resolved_at": null,
  "user_table": "administrators",
  "job_type": "reset_credentials",
  "failed": false
}
```

#### GET /account_jobs
Available for: viep

Retrieves a list of all account jobs that are not yet resolved

Returns a `200` on success.

```
[
  {
    "id": "508939c9-eb69-4ebb-8578-dd339e16f3cf",
    "user_table": "administrators",
    "job_type": "reset_credentials",
    "failed": false,
    "email": "brba@brba.nl",
    "created_at": 1674114592,
    "updated_at": 1674114696,
    "resolved_at": null,
    "response": ""
  },
  ....
]
```

#### GET /account_jobs/history
Available for: viep

Retrieves a list of all account jobs that are already resolved

Returns a `200` on success.

```
[
  {
    "id": "508939c9-eb69-4ebb-8578-dd339e16f3cf",
    "user_table": "administrators",
    "job_type": "reset_credentials",
    "failed": false,
    "email": "brba@brba.nl",
    "created_at": 1674114592,
    "updated_at": 1674114696,
    "resolved_at": 1675206000,
    "response": "Accepted by foo@foo.foo"
  },
  ....
]
```

#### POST /account_jobs/entry/{id}/accept
Available for: viep

Accepts the given account job.

Request body:

```
{
  "email": <email of requestor>,
}
```

Returns a `404` if the account job was not found.

```
{
  'error': 'Job not found'
}
```

Returns a `200` on success.

```
{
  'success': true
}
```

#### POST /account_jobs/entry/{id}/reject
Available for: viep

Rejects the given account job.

Request body:

```
{
  "email": <email of requestor>,
}
```

Returns a `404` if the account job was not found.

```
{
  'error': 'Job not found'
}
```


Returns a `200` on success.

```
{
  'success': true
}
```

#### GET /account_jobs/entry/{id}
Available for: viep

Returns information about the given account job.

Returns a `404` if the account job was not found.

Returns a `200` on success.

```
{
  "id": "508939c9-eb69-4ebb-8578-dd339e16f3cf",
  "user_table": "administrators",
  "job_type": "reset_credentials",
  "failed": false,
  "email": "brba@brba.nl",
  "created_at": 1674114592,
  "updated_at": 1674114696,
  "resolved_at": null,
  "response": "Accepted by foo@foo.foo"
}
```

#### DELETE /account_jobs/entry/{id}
Available for: viep

Deletes the given account job

Returns a `404` if the account job was not found.

```
{
  'error': 'Job not found'
}
```


Returns a `200` on success.

```
{
  'success': true
}
```

## Account requests

#### GET /account_requests/random
Available for: zeiko

Retrieves a random account request that is not yet synchronized.

Returns a `404` if no account jobs were not found.

```
{
  "id": "ecd0435a-d9b5-4a03-a18d-ade0b4ac1d71",
  "keyid_server": "comma separated list of serial numbers from the certificates used for encryption",
  "keyid_client": "hash of the public key used for encryption",
  "registration": "<smime encrypted registration data>",
  "synchronised_at": null,
  "synchronised": false
}
```

It's possible to check if you can decrypt the data by checking if the `keyid_server` contains the serial number of 
the certificate you will be using to decrypt the data.

#### GET /account_requests/entry/{id}
Available for: zeiko

Retrieves a specific account request.

Returns a `404` when the account request is not found.

See `GET /account_requests/random` for the response.

#### POST /account_requests/entry/{id}/mark
Available for: zeiko

Marks the given account request as synchronized.

Returns a `404` when the account request is not found.

Returns a `409` when the account request is already synchronized.

Returns a `200` on success.

```
{
  'success': true
}
```

#### GET /account_requests/count/unsynchronised
Available for: zeiko

Returns the number of unsynchronised account requests.

Returns a `200` on success, with a single number as the response body.

```
42
```

#### GET /account_requests
Available for: viep

Returns a list of all account requests currently available

Returns a `200` on success.

```
[
  {
    "id": "ecd0435a-d9b5-4a03-a18d-ade0b4ac1d71",
    "keyid_server": "comma separated list of serial numbers from the certificates used for encryption",
    "keyid_client": "hash of the public key used for encryption",
    "registration": "<smime encrypted account request data>",
    "synchronised_at": null,
    "synchronised": false
  }
]
```

## Notifications

#### POST /notifications
Available for: zeiko

Creates a notification for a specific user.

Request body:

```
{
  "datetime": <required datetime string>,
  "registrant": <email address of registrator>,
  "message": <message to send>,
  "source": <optional source>,
  "source_row": <optional string>,
  "source_filename": <optional string>,
  "source_submitted_at": <optional date for submission>",
}
```

Returns a `422` on validation failure.

Returns a `404` if the user was not found.

Returns a `200` on success.

```
{
  'success': true
}
```

## Audit trails

#### GET /audit_trails/random
Available for: zeiko

Retrieves a random audit trail request that is not failed and did not have a response.

Returns a `404` when the account request is not found.

Returns a `200` on success.

```
{
  "id": "124ccd1b-ff6c-4ba3-aa4d-7a58222541df",
  "created_at": "2023-01-30T14:05:12.000000Z",
  "updated_at": "2023-01-30T14:05:12.000000Z",
  "requester": "admin@example.org",
  "public_key": "",
  "registration": "-----BEGIN CMS-----\n...\n-----END CMS-----\n",
  "keyid_client": "hash of the public key used for encryption",
  "keyid_server": "comma separated list of serial numbers from the certificates used for encryption",
  "response": null,
  "resolved": false,
  "request_offset": 0,
  "parent_id": null,
  "start_date": "2023-01-23 00:00:00",
  "end_date": "2023-01-26 00:00:00",
  "aggregate_id": "834216f8-48c6-4adf-b567-689dd6e95ecf",
  "request_type": "registrant",
  "is_aggregate": false,
  "failed": false
}
```

#### POST /audit_trails
Available for: zeiko

Creates a new audit trail request.

Request body:

```
{
  "id": <uuid>,
  "payload": <encrypted payload string>,
  "is_failed": <true if the request failed, false if it succeeded>,
}
```

Returns a `422` on validation failure.

Returns a `404` if the request was not found.

Returns a `200` on success.

```
{
  'success': true
}
```

## Dossiers

#### GET /dossiers/entry/{id}
Available for: zeiko

Retrieves a given dossier entry.

Returns a `404` when the dossier request is not found.

Returns a `200` on success.

```
{
  "id": "008579a1-9dd9-4d24-9c0d-2dc016842607",
  "keyid_server": "comma separated list of serial numbers from the certificates used for encryption",
  "keyid_client": "hash of the public key used for encryption",
  "registration": "-----BEGIN CMS-----\n....\n-----END CMS-----\n",
  "dossier_id": "QKK3C3",
  "synchronised_at": null,
  "synchronised": false,
  "updated_at": "2023-01-30T13:12:53.000000Z",
  "bsn_external": null
}
```

#### POST /dossiers/entry/{id}/mark
Available for: zeiko

Marks the given dossier request as synchronized.

No request body is needed.

Returns a `404` if the dossier was not found.

Returns a `200` on success.

```
{
  'success': true
}
```

## Registrants

#### GET /registrants/random
Available for: zeiko

Retrieves a random registrant that has not been synchronized.

Returns a `404` when no registrants could be found.

Returns a `200` on success.

```
{
  "id": 2,
  "email": "admin@admin.admin",
  "is_admin": true,
  "is_auditor": true,
  "created_by": null,
  "active": true
}
```

#### POST /registrants/entry/{id}/mark
Available for: zeiko

Marks the given registrant as synchronized.

No request body is needed.

Returns a `404` if the registrant was not found.

Returns a `409` if the registrant was already synchronized.

Returns a `200` on success.

```
{
  'success': true
}
```

## Inspection requests

#### GET /inspection_requests/random
Available for: zeiko

Retrieves a random inspection request that has not failed.

Returns a `404` when no inspection request could be found.

Returns a `200` on success.

```
{
  "id": "9ab88f40-479e-4e18-a51a-8b9d03f76948",
  "created_at": "2023-01-30T14:21:48.000000Z",
  "updated_at": "2023-01-30T14:21:48.000000Z",
  "requester": "admin@admin.admin",
  "keyid_server": "comma separated list of serial numbers from the certificates used for encryption",
  "keyid_client": "hash of the public key used for encryption",
  "registration": "-----BEGIN CMS-----\n....\n-----END CMS-----\n",
  "response": null,
  "read_at": null,
  "resolved": false,
  "failed": false,
  "inspection_requests": null,
  "public_key": ""
}
```

#### POST /inspection_requests
Available for: zeiko

Adds the response for a given inspection request

Request body:

```
{
  "id": <uuid of request>,
  "payload": <encrypted payload string>,
  "is_failed": <true if the request failed, false if it succeeded>,
}
```

Returns a `422` on validation failure.

Returns a `404` if the request was not found.

Returns a `200` on success.

```
{
  'success': true
}
```

## Vaccinations

#### GET /vaccinations/random
Available for: zeiko

Retrieves a random vaccination that has not been synchronized.

Returns a `404` when no vaccination could be found.

Returns a `200` on success.

```
{
  "id": "84e5df6d-e83a-4e6c-b20b-84f7c7633bdc",
  "keyid_server": "comma separated list of serial numbers from the certificates used for encryption",
  "keyid_client": "hash of the public key used for encryption",
  "registration": "-----BEGIN CMS-----\n....\n-----END CMS-----\n",
  "synchronised_at": null,
  "synchronised": false
}
```

#### GET /vaccinations/entry/{id}
Available for: zeiko

Retrieves a given vaccination based on ID

Returns a `404` when vaccination could be found.

Returns a `200` on success.

See POST /vaccinations for the response body.

#### POST /vaccinations/entry/{id}/mark
Available for: zeiko

Marks the given vaccination as synchronized.

No request body is needed.

Returns a `404` if the registrant was not found.

Returns a `409` if the registrant was already synchronized.

Returns a `200` on success.

```
{
  'success': true
}
```

#### GET /vaccinations/count/unsynchronised
Available for: zeiko

Returns the number of unsynchronised vaccinations.

Returns a `200` on success, with a single number as the response body.

```
42
```

## Users

#### GET /user/{email}
Available for: viep

Returns information about the given user

Returns a `404` if the user was not found.

Returns a `200` on success.

```
{
  "id": 1,
  "name": "brba",
  "email": "brba@brba.nl",
  "email_verified_at": null,
  "is_admin": true,
  "is_auditor": true,
  "onboarded": true,
  "password_updated_at": "2023-01-19 08:41:21",
  "created_by": null,
  "active": true,
  "last_login_at": "2023-01-19 08:41:10",
  "organisation": {
    "id": "85a004e5-be76-466d-b296-b6e9fd2b8122",
    "name": "Acme Org",
    "agb_code": "AGB001"
  },
  "agb_code": "AGB001"
}
```

#### POST /user/{email}
Available for: viep

Updates the given user

Request body:

```
{
  "name": <required name of the user>,
  "is_admin": <boolean>,
  "is_auditor": <boolean>,
  "agb_code": <optional agb code to set>,
  "password": <optional plaintext password to set>,
  "two_factor_secret": <optional two factor secret to set>,
}
```

Returns a `422` on validation failure.

Returns a `404` if the request was not found.

Returns a `200` on success.

```
{
  'success': true
}
```

#### POST /user
Available for: viep, zeiko

Creates a new user.

Request body:

```
{
  "name": "required|string",
  "email": "required|email|unique:users,email",
  "is_admin": "required",
  "is_auditor": "bool",
  "organisation": "string",
  "agb_code": "string|nullable",
  "password": "string|nullable",
  "two_factor_secret": "string|nullable",
}
```

If no password is given, the password will be reset to a random password which is returned in the response.
If no two factor secret is given, two factor authentication will be generated and returned in the response.


Returns a `422` on validation failure or user (email) already exists

Returns a `200` on success.

```
{
  'initial_password': <(generated) plain text password>,
  'otp_url': <otp url for two factor authentication>
}
```

#### POST /user/activate
Available for: viep, zeiko

Reactivates the given user.

Request body:

```
{
  "user_email": "required|string",
}
```

Returns a `422` on validation failure (ie: user not found)

Returns a `204` on success.

#### POST /user/deactivate
Available for: viep, zeiko

Deactivates the given user.

Request body:

```
{
  "user_email": "required|string",
}
```

Returns a `422` on validation failure (ie: user not found)

Returns a `204` on success.

#### POST /user/reset
Available for: viep, zeiko

Resets the given password and/or two factor authentication for the given user.

Request body:

```
{
  "user_email": "required|string",
  "password": <optional plain text password>,
  "two_factor_secret": <optional two factor secret>
}
```

If no password is given, the password will be reset to a random password which is returned in the response.
If no two factor secret is given, two factor authentication will be generated and returned in the response.

Returns a `422` on validation failure.

Returns a `200` on success.

```
{
  'initial_password': <(generated) plain text password>,
  'otp_url': <otp url for two factor authentication>
}
```

#### GET /users
Available for: viep, zeiko

Retrieves a list of users.

Query parameters:

```
    since: <timestamp> (optional)
    filter: <filter> (optional)
    pagelength: <pagelength> (optional)
    page: <page> (optional)
```

Returns a `200` on success.

```
{
  "meta": {
    "total": 2,
    "count": 2,
    "current_page": 1,
    "last_page": 1
  },
  "entries": [
    {
      "id": 1,
      "name": "brba",
      "email": "brba@brba.nl",
      "email_verified_at": null,
      "is_admin": true,
      "is_auditor": true,
      "onboarded": true,
      "password_updated_at": "2023-01-19 08:41:21",
      "created_by": null,
      "active": true,
      "last_login_at": "2023-01-19 08:41:10",
      "organisation": {
        "id": "85a004e5-be76-466d-b296-b6e9fd2b8122",
        "name": "admin",
        "agb_code": "AGB001"
      },
      "agb_code": "AGB001"
    },
    {
      "id": 2,
      "name": "admin",
      "email": "admin@admin.admin",
      "email_verified_at": null,
      "is_admin": true,
      "is_auditor": true,
      "onboarded": true,
      "password_updated_at": "2023-01-30 14:57:06",
      "created_by": null,
      "active": true,
      "last_login_at": "2023-01-30 15:03:55",
      "organisation": {
        "id": "85a004e5-be76-466d-b296-b6e9fd2b8122",
        "name": "admin",
        "agb_code": "AGB001"
      },
      "agb_code": "AGB001"
    }
  ]
}
```

## Organisations

#### GET /organisations
Available for: viep

Returns a list of all organisations currently available

Returns a `200` on success.

```
[
  {
    "id": "85a004e5-be76-466d-b296-b6e9fd2b8122",
    "agb_code": "AGB001",
    "label": "admin",
    "user_count": 0,
    "admin_count": 2
  },
  ....
]
```

#### POST /organisation
Available for: viep, zeiko

Creates a new organisation.

Request body:

```
{
  "id": "required|string",
  "label": "required|string",
  "agb_code": "required|string",
}
```

Returns a `422` on validation failure.

Returns a `200` on success.

```
{
  'success': true
}
```

#### POST /organisation/entry/{id}
Available for: viep, zeiko

Updates the given organisation.

Creates a new organisation.

Request body:

```
{
  "label": "required|string",
  "agb_code": "required|string",
}
```

Returns a `422` on validation failure.

Returns a `200` on success.

```
{
  'success': true
}
```

## Vaccine batches

#### GET /vaccine-batches
Available for: viep

Returns a list of all vaccine batches currently available

Returns a `200` on success.

```
[
  {
    "hpk_code": "2924528",
    "product_name": "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
    "lot_number": "EJ6795",
    "entry_date": "2021-01-03T23:00:00.000000Z",
    "expiration_date": "2021-04-29T22:00:00.000000Z"
  },
  {
    "hpk_code": "2924528",
    "product_name": "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
    "lot_number": "EJ6796",
    "entry_date": "2021-01-03T23:00:00.000000Z",
    "expiration_date": "2021-04-29T22:00:00.000000Z"
  },
  {
    "hpk_code": "2924528",
    "product_name": "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
    "lot_number": "EM0477",
    "entry_date": "2021-01-10T23:00:00.000000Z",
    "expiration_date": "2021-04-29T22:00:00.000000Z"
  },
  {
    "hpk_code": "2924528",
    "product_name": "COVID-19 VACCIN PFIZER INJVLST 0,3ML",
    "lot_number": "EJ6134",
    "entry_date": "2021-01-17T23:00:00.000000Z",
    "expiration_date": "2021-04-29T22:00:00.000000Z"
  }
]
```

#### POST /vaccine-batches
Available for: viep, zeiko

Adds a new HPK code to the database.

Request body:

```
{
  "hpk_code": <hpk code>,
  "product_name": <product name>,
  "lot_number": <lot number>,
  "entry_date": <entry date>,
  "expiration_date": <expiration date>
}
```

Returns a `422` if the request body is invalid.

Returns a `200` on success.

```
{
  'success': true
}
```

## General Notifications

#### POST /general-notification
Available for: viep, zeiko

Creates a new general notification.

Request body:

```
{
  "uuid": "required|string",
  "title": "required|string",
  "description": "required|string",
  "category": "required|string",
  "notification_class": "required|string",
  "start_date": "nullable|string",
  "end_date": "nullable|string",
  "needs_confirmation": "nullable|boolean",
  "is_enabled": "nullable|boolean",
}
```

Returns a `422` on validation failure.

Returns a `200` on success.

```
{
  'success': true
}
```

#### POST /general-notification/{id}
Available for: viep, zeiko

Updates the given general notification.

Request body:

```
{
  "title": "required|string",
  "description": "required|string",
  "category": "required|string",
  "notification_class": "required|string",
  "start_date": "nullable|string",
  "end_date": "nullable|string",
  "needs_confirmation": "nullable|boolean",
  "is_enabled": "nullable|boolean",
}
```

Returns a `422` on validation failure.

Returns a `200` on success.

```
{
  'success': true
}
```

#### DELETE /general-notification/{id}
Available for: viep, zeiko

Deletes the given general notification

Returns a `404` if the general notification was not found.

Returns a `200` on success.

```
{
  'success': true
}
```


