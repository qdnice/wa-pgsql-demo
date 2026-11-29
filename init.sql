DO $$
BEGIN
  IF NOT EXISTS (SELECT FROM pg_roles WHERE rolname = 'pgdemo') THEN
    CREATE ROLE pgdemo LOGIN PASSWORD 'pgdemo_pass';
  END IF;
END $$;
ALTER ROLE pgdemo CREATEDB;
SELECT 'CREATE DATABASE pg_demo OWNER pgdemo'
WHERE NOT EXISTS (SELECT FROM pg_database WHERE datname = 'pg_demo')\gexec
