### User management

To get started, clone this repository to a proper document root , this is 'htdocs'.

Right outside the document root, create a file called 'env.json' and keep the contents of the file similar to the following.

```
{
    "database": "user_mgmt_api",
    "username": "root",
    "password": "password",
    "server": "localhost",
    "jwt_secret": "REPLACE_WITH_A_LONG_RANDOM_SECRET_AT_LEAST_32_CHARS"
}
```

In the above configuration, `env.json` should sit exactly `/var/www/env.json` here.

This will be called by the API functions to get the database connection.

### Virtual Host Apache Config:

```
<VirtualHost *:80>
    // ServerAdmin hello@sibidharan.me or ServerAdmin you@localhost       
    DocumentRoot "/var/www/{file_path}"
    // ServerName api1.selfmade.ninja 

        ErrorLog ${APACHE_LOG_DIR}/error.log
        CustomLog ${APACHE_LOG_DIR}/access.log combined

    <Directory "/var/www/{file_path}">
            Options Indexes FollowSymLinks ExecCGI Includes
            AllowOverride All
            Require all granted
    </Directory>
</VirtualHost>

```

import the database export located at `database/export.sql`