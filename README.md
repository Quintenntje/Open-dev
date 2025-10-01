# 🌟 Micro Community

A vibrant community platform where developers can share ideas, collaborate on projects, and build the future of technology together. Built with PHP MVC architecture, this application provides a modern, intuitive interface for creating and engaging with community posts.

## ✨ Features

### 👤 User Management

- **User Authentication** - Secure registration and login system
- **User Profiles** - Personalized user profiles with activity tracking
- **Session Management** - Persistent user sessions across the platform

### 📝 Post Management

- **Create Posts** - Share your ideas, questions, and projects with the community
- **Edit Posts** - Update your posts with new information
- **Delete Posts** - Remove posts you no longer need
- **Browse Posts** - Explore all community posts in an organized list view
- **Post Details** - View individual posts with full content and comments
- **Search Functionality** - Find posts by keywords and topics
- **Category System** - Organize posts by topics for easy discovery
- **Image Uploads** - Attach images to your posts for better visualization

### 💬 Engagement Features

- **Comments System** - Engage in discussions with other community members
- **Voting System** - Upvote and downvote posts to surface quality content
- **Real-time Stats** - Track active community members, total posts, and available topics

### 🎨 User Interface

- **Modern Design** - Clean, responsive interface with intuitive navigation
- **Hero Section** - Welcoming landing page with community stats
- **Component-based CSS** - Modular styling system for consistent design
- **Mobile Responsive** - Fully responsive design that works on all devices

## 🛠️ Technologies Used

- **PHP** - Server-side scripting language
- **MVC Architecture** - Model-View-Controller design pattern for organized code
- **Bramus Router** - Modern PHP routing library
- **MySQL** - Relational database management
- **Composer** - Dependency management
- **phpdotenv** - Environment configuration management
- **DDEV** - Docker-based local development environment

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **DDEV** - For local development environment
- **Composer** - For PHP dependency management
- **MySQL Workbench** (or another DBMS) - For database management
- **PHP 7.4+** - Required PHP version

## 🚀 Getting Started

### 1. Clone and Setup

```bash
# Clone the repository
cd micro-community
```

### 2. Configure DDEV

If there's no `.ddev` folder or you need to reconfigure:

```bash
ddev config
```

**Important:** Make sure to set the root directory to `public` during configuration.

> Ensure you have a unique name for your DDEV server. You can modify this later in `.ddev/config.yaml`

### 3. Start the Server

```bash
ddev start
```

### 4. Install Dependencies

If the `./vendor` folder doesn't exist, install dependencies via Composer:

```bash
ddev composer install
```

### 5. Environment Configuration

1. Copy the example environment file:

   ```bash
   cp example.env .env
   ```

2. Update the `.env` file with your configuration:

   ```env
   BASE_URL=/
   SITE_NAME="Micro Community"
   DEV_MODE=true

   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=db
   DB_USERNAME=db
   DB_PASSWORD=db
   ```

### 6. Database Setup

#### Connect to the Database

1. Open MySQL Workbench or your preferred DBMS
2. Run `ddev describe` to find your MySQL server port (e.g., 9876)
3. Connect with these credentials:
   ```
   Host: 127.0.0.1
   Port: [Port from ddev describe]
   User: root
   Password: root
   ```

#### Import Database

1. You'll see a database named `db` in the schema list
2. Double-click the database name to connect (it will appear in bold)
3. Import your SQL file via `File` > `Open SQL Script...`
4. Execute the script (lightning bolt icon in MySQL Workbench)

> **Note:** PHP connects to the database using different credentials (as shown in InDocker section of `ddev describe`):
>
> ```
> Host: db
> Port: 3306
> User: db
> Password: db
> Database: db
> ```

### 7. Launch the Application

```bash
ddev launch
```

Or click on one of the URLs listed in `ddev describe`.

## 📁 Project Structure

```
micro-community/
├── Controllers/          # Application controllers
│   ├── AuthController.php
│   ├── PostController.php
│   ├── CommentController.php
│   └── ProfileController.php
├── Models/              # Data models
│   ├── User.php
│   ├── Post.php
│   ├── Comment.php
│   └── Category.php
├── views/               # View templates
│   ├── home.php
│   ├── login.php
│   ├── register.php
│   ├── post/
│   └── profile/
├── public/              # Public assets
│   ├── css/            # Stylesheets
│   ├── js/             # JavaScript files
│   ├── uploads/        # User uploaded files
│   └── index.php       # Application entry point
├── routes.php           # Application routes
├── config.php           # Configuration settings
├── composer.json        # PHP dependencies
└── .env                # Environment variables
```

## 💡 Usage Tips

1. **Creating Posts**: Log in and click "Create Post" from the home page or navigation
2. **Engaging with Content**: Use the voting system to help surface quality content
3. **Finding Topics**: Use categories and search to discover relevant discussions
4. **Building Your Profile**: Keep posting and commenting to build your community presence

## 🔧 Development

The project follows MVC architecture with:

- **Models** handle database operations and business logic
- **Views** contain the presentation layer
- **Controllers** coordinate between Models and Views

CSS is organized in a component-based system for maintainability and reusability.



