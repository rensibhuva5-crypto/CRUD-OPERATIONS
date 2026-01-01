<?php
include 'connect.php';   // has session_start()

// if already logged in, do NOT show login form, go to index
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!-- then your normal HTML login form starts here -->



<form method="post" action="index.php">
        <table border="1" align="center">
          
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email"></td>
            </tr>

             <tr>
                <td>Password:</td>
                <td><input type="password" name="password"></td>
            </tr>
           
            <tr>
                <td align="center" colspan="2">
                    <input type="submit" name="login" value="login">
                    <input type="reset" name="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>
    <br>

