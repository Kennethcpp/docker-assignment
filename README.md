# FINUPS – Is a Dockerised Logistics and Shipping Application

**Docker Hub:** https://hub.docker.com/r/kemilatechnologies/finups

## What the application does
The application FINUPS is a PHP and MariaDB courier application. Users can register, sign in, book shipments,
track them by tracking number, view a dashboard and send contact messages.

## How to build and run
Requirements: Docker Desktop (or Docker Engine with the Compose plugin).

    .env      # DOCKERHUB_USER=kemilatechnologies
    docker compose up -d --build
    docker compose ps

Open http://localhost:8080

## Docker Compose services
| Service | Image | Purpose |
|---|---|---|
| web | built from `Dockerfile` (PHP 8.2 + Apache) | runs the application on port 8080 |
| db | mariadb:10.11 | stores the data |

## How the Docker volume works
The named volume `finups-db-data` is mounted at `/var/lib/mysql`. Data stays there when containers
are stopped, removed or rebuilt. `docker compose down` keeps it; `docker compose down -v` deletes it.
`db/init.sql` creates the tables only when the volume is empty.

## How the containers communicate
Both containers join the bridge network `finups-net`. The web container reaches MariaDB using the
service name `db` as the hostname (port 3306). The database port is not published to the host.
`web` starts only after the database health check passes.

## What i learned: 
I learned how to write a Dockerfile, build a Docker image and run my application in containers. I used Docker Compose to run the web and database services together, connected them through a Docker network, and used a volume to keep the database data after the containers are removed. I also learned how to push an image to Docker Hub and my project to GitHub.

## Common commands
    docker compose logs -f | shows the messages from both containers
    docker compose down     |
    docker compose up -d

## Push to Docker Hub
    docker login
    docker compose push web

## Screenshots
![Docker images](screenshots/docker-images.png)
![Docker Hub repository](screenshots/dockerhub-repository.png)
![Docker volumes](screenshots/docker-volumes.png)
![Docker network](screenshots/docker-network.png)
![Docker Compose](screenshots/docker-compose.png)


![Docker build](screenshots/docker-build.png)
![Home page](screenshots/home.png)
![Register](screenshots/register.png)
![Booking](screenshots/booking.png)
![Tracking](screenshots/tracking.png)
