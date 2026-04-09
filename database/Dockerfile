# We chose the LTS version
FROM mariadb:11.8.6

# Copy the initialization scripts so mariadb run them at the start
COPY ./init/ /docker-entrypoint-initdb.d/

EXPOSE 3306