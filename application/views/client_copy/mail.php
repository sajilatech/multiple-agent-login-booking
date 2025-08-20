<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <style>
        h1{
          width: 100%;
        }
    </style>
<body>

  <div style="font-family: 'Trebuchet MS', Helvetica, sans-serif;width: 100%;max-width: 1024px;margin: 0 auto;float: none;">
    <table >
      <tbody>
        <tr>
          <!-- Agent Logo-->
          <td align="left" width="20%" valign="middle" style="padding-right:15px"> <img src="<?php echo base_url("/uploads/logo/sys.jpg"); ?>" alt="sys" width="130" style="width:125px;max-height:100px;"> </td>
        </tr>
      </tbody>
    </table>
    <hr>
    <p><b>Dear <?php echo $cfname;?>,</b></p></br>
          <p>Based on your request, below is the password which has been auto generated for your account.</p>
          <p>Your Password is <b><?php echo $password;?></b></p> 
          <p><a href='http://mazayatrips.in/proto/b2clive/'>Click here to login</a> With your Email Id:<?php echo $email;?></p>

          <p>You can change your password after logging in using these credentials. Please keep changing your passwords for security reasons.</p>
          <p></p> </br>
          <p>Regards,<br>
             SYS </p>

  </div>
</body>
</html>