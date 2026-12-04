<?php
# Memulakan fungsi session
session_start();

# memanggil fail header.php
include('header.php');
?>

<!-- Tajuk antaramuka log masuk -->
<h3>Login Ahli</h3>

<!-- borang daftar masuk (log in/sign in) -->
<form action='login-proses.php' method='POST'>


<!-- Start testing-->
<table>
<tr>
<td>No kad pengenalan</td>
<td> <input type='text'      name='nokp'><br></td>
</tr>
<tr>
<td>Kata Laluan</td>
<td> <input type='katalaluan'      name='katalaluan'</td>
</tr>
<tr>
<td></td>
<td> <input type='submit'      name='Login'</td>
</tr>

</table>

<!--End testing-->

</form>
<?php include ('footer.php'); ?>