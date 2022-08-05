# laravel-passport-oauth2

-   Required php version 8.0
-   Required laravel version 9.0
-   Install laravel/breeze package from https://laravel.com/docs/9.x/starter-kits#laravel-breeze
-   Install laravel/passport package from https://laravel.com/docs/9.x/passport
-   Install phpunit version "^8.0|^9.5.10"

# Run follow Apis

1. GET - http://localhost:8000/oauth/authorize?client_id=1&redirect_uri=https://jsonplaceholder.typicode.com/users&response_type=code&scope&state=bababababababababababababababababababab

--> change client_id,redirect_uri as per your project

2. POST - http://localhost:8000/oauth/token

Body:<br>
grant_type = authorization_code,<br>
client_id = <br>
client_secret=<br>
redirect_uri=<br>
code=

3. GET - http://localhost:8000/api/user

4. POST - http://localhost:8000/api/posts/new

Body:<br>
title =<br>
content =<br>

5. GET - http://localhost:8000/api/posts
