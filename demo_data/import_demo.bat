:: Do not show the commands being executed
@echo off
echo =======================================================
echo    IMPORTATION DU CATALOGUE DE DEMO (DONNEES + IMAGES)
echo =======================================================
echo.

:: Import the SQL file into the database
echo [1/3] Importation de la base de donnees (demo_catalog.sql)...
:: Replace the password as needed
docker exec -i theSimsDen-mariadb mariadb -u theSimsDen_user -pMY_SQL_PASSWORD theSimsDen < demo_catalog.sql
if %errorlevel% neq 0 (
    echo Erreur lors de l'importation SQL
    pause
    exit /b %errorlevel%
)

:: Copy the images to the api_uploads volume
echo [2/3] Copie des images vers le volume api_uploads...
docker cp images\. theSimsDen-backend:/var/www/html/public/img/games/
if %errorlevel% neq 0 (
    echo Erreur lors de la copie des images
    pause
    exit /b %errorlevel%
)

:: Repair the permissions for the www-data user (we need to do this because the files are copied as root)
echo [3/3] Application des permissions (www-data)...
docker exec theSimsDen-backend chown -R www-data:www-data /var/www/html/public/img/games/

echo.
echo =======================================================
echo Succes ! Le catalogue a ete importe avec succes
echo Rechargez la page web pour voir les jeux
echo =======================================================
pause