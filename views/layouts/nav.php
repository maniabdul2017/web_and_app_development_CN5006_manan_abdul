<?php

$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-dashboard">
    <div class="container">
        <div class="nav-brand">
            <h1 class="logo-icon">
                <img src="<?php echo BASE_URL; ?>/pictures/graduation-cap.svg" alt="Graduation Cap Icon"> 
                Metropolitan College
            </h1>
        </div>
        
        <div class="nav-links" id="navLinks">
            <?php if (isset($_SESSION['user_id'])): ?>
             
                
                <?php if (hasRole(ROLE_STUDENT)): ?>
                 <a href="<?php echo BASE_URL; ?>/views/dashboard.php" class="nav-link<?php echo ($current_page == 'dashboard.php') ? ' active' : ''; ?>">
                    <img src="<?php echo BASE_URL; ?>/pictures/home.svg" alt="dashboard" style="height:18px;width:18px;display:inline;"> Dashboard
                </a>
                    <a href="<?php echo BASE_URL; ?>/views/subjects.php" class="nav-link<?php echo ($current_page == 'subjects.php') ? ' active' : ''; ?>">
                        <img src="<?php echo BASE_URL; ?>/pictures/books.svg" alt="books" style="height:18px;width:18px;display:inline;"> Subjects
                    </a>
                    <a href="<?php echo BASE_URL; ?>/views/assignments.php" class="nav-link<?php echo ($current_page == 'assignments.php') ? ' active' : ''; ?>">
                        <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="memo" style="height:18px;width:18px;display:inline;"> Assignments
                    </a>
                    <a href="<?php echo BASE_URL; ?>/views/grades.php" class="nav-link<?php echo ($current_page == 'grades.php') ? ' active' : ''; ?>">
                        <img src="<?php echo BASE_URL; ?>/pictures/bar-chart.svg" alt="grades" style="height:18px;width:18px;display:inline;"> Grades
                    </a>
                <?php elseif (hasRole(ROLE_PROFESSOR)): ?>
                       <a href="<?php echo BASE_URL; ?>/views/dashboard.php" class="nav-link<?php echo ($current_page == 'dashboard.php') ? ' active' : ''; ?>">
                    <img src="<?php echo BASE_URL; ?>/pictures/home.svg" alt="dashboard" style="height:18px;width:18px;display:inline;"> Dashboard
                </a>
                    <a href="<?php echo BASE_URL; ?>/views/subjects.php" class="nav-link<?php echo ($current_page == 'subjects.php') ? ' active' : ''; ?>">
                        <img src="<?php echo BASE_URL; ?>/pictures/books.svg" alt="books" style="height:18px;width:18px;display:inline;"> Classes
                    </a>
                     <a href="<?php echo BASE_URL; ?>/views/students.php" class="nav-link<?php echo ($current_page == 'students.php') ? ' active' : ''; ?>">
                        <img src="<?php echo BASE_URL; ?>/pictures/persons.svg" alt="students" style="height:18px;width:18px;display:inline;"> Students
                    </a>
                    <a href="<?php echo BASE_URL; ?>/views/assignments.php" class="nav-link<?php echo ($current_page == 'assignments.php') ? ' active' : ''; ?>">
                        <img src="<?php echo BASE_URL; ?>/pictures/memo.svg" alt="memo" style="height:18px;width:18px;display:inline;"> Assignments
                    </a>
                    <a href="<?php echo BASE_URL; ?>/views/grading.php" class="nav-link<?php echo ($current_page == 'grading.php') ? ' active' : ''; ?>">
                        <img src="<?php echo BASE_URL; ?>/pictures/bar-chart.svg" alt="grading" style="height:18px;width:18px;display:inline;"> Grading
                    </a>
                <?php endif; ?>
                
                <span class="user-info">
                    <img src="<?php echo BASE_URL; ?>/pictures/person.svg" alt="person">
                    <?php echo htmlspecialchars($_SESSION['username']); ?> 
                    (<?php echo hasRole(ROLE_STUDENT) ? 'Student' : 'Professor'; ?>)
                </span>
                
                <a href="<?php echo BASE_URL; ?>/api/subjects-handler.php?action=logout" class="btn btn-secondary btn-small">Logout</a>
                
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>/views/login.php" class="nav-link<?php echo ($current_page == 'login.php') ? ' active' : ''; ?>">Login</a>
                <a href="<?php echo BASE_URL; ?>/views/register.php" class="btn btn-primary btn-small">Register</a>
            <?php endif; ?>
        </div>

        <button class="theme-toggle-navbar" id="themeToggle" aria-label="Toggle theme">
            <img src="<?php echo BASE_URL; ?>/pictures/sun.svg" alt="Light mode" class="sun-icon">
            <img src="<?php echo BASE_URL; ?>/pictures/moon.svg" alt="Dark mode" class="moon-icon">
        </button>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>