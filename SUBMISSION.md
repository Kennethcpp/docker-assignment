# Docker Assignment Submission
Full Name: Kenneth Onyeonoro
GitHub Repository Link: https://github.com/Kennethcpp/docker-assignment.git
DockerHub Repository Link: https://hub.docker.com/r/YOUR_DOCKERHUB_USERNAME/finups
Application Description: FINUPS, a PHP and MariaDB logistics app for booking and tracking shipments.
Docker Compose Status: (write "Running" after you confirm with docker compose ps)
Screenshots: Included in the repository.

## Brief Explanation
1. Volumes: the named volume finups-db-data is mounted at /var/lib/mysql, so data survives container removal and rebuilds.
2. Networking: a bridge network, finups-net, joins both containers. The app connects to MariaDB by the service name db. Only the web port (8080) is published.
3. Services: web (PHP 8.2 + Apache, built from my Dockerfile) and db (MariaDB 10.11 with a health check).
4. What I learned: I learned how to write a Dockerfile, build a Docker image and run my application in containers. I used Docker Compose to run the web and database services together, connected them through a Docker network, and used a volume to keep the database data after the containers are removed. I also learned how to push an image to Docker Hub and my project to GitHub.

