# YOWL APPLICATION

YOWL is a community on the web.  
The goal is to comment everything, everywhere on the web - Content, Articles, Products, Forums, or enyelse thing on internet. The target users are people of 13-35 years old. They post their thoughts about any topics from internet and chat in the comments section.  
The application is build with a collection of technologies like VUE.JS, LARAVEL and TAILWINDCSS. It is subdivided on three part.

## PART ONE

The first part of the project is the API build with LARAVEL.  
It contains all the backend part of the YOWL project. All the users authentification and CRUD with the distinction of the admin with the other users, all the comments CRUD. All the request fonctionnalities are available from this api. Just needed to call them with the differents endpoints availables.  

#### Lauching the application backend

You must install LARAVEL dependencies to launch the application backend (You will need a terminal):  
- After downloading the project, enter in the yowl-backend directory (cd yowl-backend),
- Then, install the laravel dependencies with composer (composer install),
- Install other dependencies with npm (npm install),
- Run the serve with php artisan (php artisan serve), normally open the server at http://127.0.0.1:8000 or http://localhost:8000  

## PART TWO

The second part of the project is the frontend build with VUE.JS.
It contains all the frontend part of the YOWL project. All the views going from the user interface to the user experience, throught users and admin interface and experiences. There is the landing page with a contact page accessible to everyone user in the world. 13-35 years old people are permit to register to the community and post comments.

#### Lauching the application frontend

Then the php server is launch, you will need to launch the VUE.JS server needing node.js installed in your computer :  
- Go back to the repository directory with cd (cd ..),
- Enter in the yowl-frontend directory (cd yowl-frontend),
- Install the dependencies needed for the launch of VUE.JS (npm install),
- Then, run the server with npm (npm run dev) 

#### Steps to deploy the frontend and backend Docker images for the YOWL web application

- Update these backend environment variables in your .env file as follows:
DB_CONNECTION=mysql
DB_HOST=database
DB_PORT=3306
DB_DATABASE=yowl
DB_USERNAME=yowl_user
DB_PASSWORD=yowl_password
FRONTEND_URL=http://localhost:8080 
- To avoid potential CORS issues that could occur, in the cors.php file located in the config folder, update this line as follows:
  'allowed_origins' => explode(',',
env('CORS_ALLOWED_ORIGINS', 'http://localhost:8080')),
- Go to the project root and run:
docker compose up -d --build
- Once the containers are built and mounted, before performing any other actions, run the following commands from the command line:
docker compose exec backend php artisan migrate:fresh:
migrates the database
docker compose exec backend php artisan storage:link:
allows image storage
- To connect to the mariadb database container from the command line and perform operations:
docker exec -it yowl_db bash
mariadb -u yowl_user -p // Enter the password after:
yowl_password
- The frontend will be accessible at:
http://localhost:8080
- The backend will be accessible at:
http://localhost:8000
- Useful Docker commands (go to the project root to run these commands):
docker compose ps: view running containers
docker compose down: stop all containers related to yowl

## PART THREE

The third part of the application is the extension build with HTML CSS and JAVASCRIPT. The extension is available anywhere on internet and permit to the user to select any content and comment it. This comment will appear on the YOWL Space of the community and will be visible by everyone logged.

#### Launching the extension

Must go to the chrome or anyelse web navigator and install it. Register or login with your credentials and enjoy the differents comments arround the world.
