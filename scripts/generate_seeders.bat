@echo off
REM SQL-to-Laravel Seeder Generator - Windows Wrapper
REM Usage: generate_seeders.bat

python scripts\stream_sql_to_seeders.py --sql ofijancom_meeas.sql --out database\seeders\generated --batch 500
pause
