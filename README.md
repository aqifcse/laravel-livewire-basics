## Docker Setup

To get this project running with Docker Compose, follow these steps:

1.  **Build the Docker images:**
    ```bash
    docker compose build --no-cache
    ```

2.  **Start the Docker containers:**
    ```bash
    docker compose up -d
    ```

3.  **Install PHP dependencies (Composer):**
    ```bash
    docker compose exec app composer install
    ```

4.  **Generate application key:**
    ```bash
    docker compose exec app php artisan key:generate
    ```

5.  **Run database migrations:**
    ```bash
    docker compose exec app php artisan migrate
    ```

6.  **Install Node.js dependencies:**
    ```bash
    docker compose exec app npm install
    ```

7.  **Build frontend assets:**
    ```bash
    docker compose exec app npm run build
    ```

8.  **Access the application:**
    Open your browser and navigate to `http://localhost` or `http://localhost/products` to see the Livewire CRUD.

9.  **Stop the Docker containers:**
    ```bash
    docker compose down --remove-orphans
    ```