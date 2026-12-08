#!/bin/bash
set -e   # s'arrête à la première erreur

cd "$(dirname "$0")/database"
rm -f gargote.db
sqlite3 gargote.db < schema.sql
sqlite3 gargote.db < seed.sql
echo "Base créée : $(pwd)/gargote.db"