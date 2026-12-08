rm -f database/gargote.db
sqlite3 database/gargote.db < database/schema.sql
sqlite3 database/gargote.db < database/seed.sql