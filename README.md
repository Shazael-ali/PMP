<p align="center">
    <a href="https://github.com/yiisoft" target="_blank">
        <img src="https://avatars0.githubusercontent.com/u/993323" height="100px">
    </a>
    <h1 align="center">Codendot Payment Manager</h1>
    <h4> Using Yii2 Basic Project Template </h4>
    <br>
</p>

Yii 2 Basic Project Template is a skeleton [Yii 2](https://www.yiiframework.com/) application best for
rapidly creating small projects.

The template contains the basic features including user login/logout and a contact page.
It includes all commonly used configurations that would allow you to focus on adding new
features to your application.

DIRECTORY STRUCTURE
-------------------

      assets/             contains assets definition
      commands/           contains console commands (controllers)
      config/             contains application configurations
      controllers/        contains Web controller classes
      mail/               contains view files for e-mails
      models/             contains model classes
      runtime/            contains files generated during runtime
      tests/              contains various tests for the basic application
      vendor/             contains dependent 3rd-party packages
      views/              contains view files for the Web application
      web/                contains the entry script and Web resources

## System Requirements

- PHP 7.4 or higher (PHP 8.3.6 recommended)
- Node.js 16.6 or higher
- MariaDB 10.4.32 - 10.11.2 or compatible MySQL database
- Composer for PHP dependencies
- npm for frontend dependencies

## Environment Setup

## Installation

1. **Clone the repository:**
   ```
   git clone [repository-url]
   cd [project-directory]
   ```

2. **Install PHP dependencies:**
   ```
   composer install
   ```

3. **Install frontend dependencies:**
   ```
   npm install
   ```
   Notes : this command was not use it in the project if you decide to implemented please make sure to add 
   node modules directory to the .gitignore file

4. **Set up the database:**
   - Create a database named `pmp_db`
   - Import the database schema (if available)
   - Name the database in the .env.php after you copied to the root directory 

5. **Configure environment:**
   - Check the `.env.php` file for environment-specific settings
   - Adjust database credentials if necessary

Notes : if the Yii2 is not installed in your devices please run the followings command 
```
php ./init
```

## Development

### Frontend Development

The project currently uses pure CSS for styling with no build process. However, the following npm commands have been added for future implementation of SASS:

```
npm run sass
```
```
npm run sass:watch
```
```
npm start
```
Note: These commands are prepared for future development when SASS may be added to the project.

### Backend Development

This project follows the Yii2 MVC architecture. 

To go locally you can use 
```
php yii serve
```   

## Contributors
- Shaza El Ali - Original Developer
- Youssef Al Mostafa - Make some updates and fixes

---
Made with ❤️ by Shaza El Ali
