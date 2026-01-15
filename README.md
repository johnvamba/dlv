
Just run the following commands.

```
docker compose up --build -d
docker compose exec app php artisan migrate
```

Changelogs:

- API Structure with Sanctum
- Trade model/controller/migration added with queue job
- Test Vue Components added
  
Notes:
	API is work-in-progress
	Dockerized scheduler not working yet
	API with search not complete yet.