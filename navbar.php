<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
.navbar {
    background:#0d6efd;
    color:white;
    padding:12px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.navbar a {
    color:white;
    text-decoration:none;
    margin-left:15px;
    font-weight:500;
}
.navbar a:hover {
    text-decoration:underline;
}
.search-form input {
    padding:5px 10px;
    border-radius:5px;
    border:none;
    outline:none;
}
</style>

<div class="navbar">
    <div>
        <strong>ZUJ Programmers</strong>
    </div>

    <div class="search-form">
        <form action="chat.php" method="GET">
            <input 
                type="text" 
                name="q" 
                placeholder="رقم جامعي أو اسم"
                value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>"
            >
        </form>
    </div>

    <div>
        <a href="home.php">Home</a>
        <a href="chat.php">Chat</a>
        <a href="logout.php" style="color:yellow;">Logout</a>
    </div>
</div>
