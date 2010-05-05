sqlite3 db.sq3 "select 'delete from ' || name || ';' from sqlite_master where type = 'table'" > db_delete.sql

sqlite3 db.sq3 "select 'drop table if exists ' || name || ';' from sqlite_master where type = 'table'" > db_drop_tables.sql

sqlite3 db.sq3 "select 'drop trigger if exists ' || name || ';' from sqlite_master where type = 'trigger'" > db_drop_triggers.sql

sqlite3 db.sq3 ".schema" > db_create.sql

sqlite3 db.sq3 ".dump" > db_dump.sql

sqlite3 db.sq3 "select '.mode insert ' || name || '
select * from ' || name || ';' from sqlite_master where type = 'table'" > get_inserts.sql

sqlite3 db.sq3 ".read get_inserts.sql" > db_populate.sql

