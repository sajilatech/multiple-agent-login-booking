<!DOCTYPE html>
<html>
  <head>
    <meta charset='UTF-8'>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
  </head> 
  <body  style=" margin: 0 auto;">
    <div style="font-family: 'Trebuchet MS', Helvetica, sans-serif;width: 100%;max-width: 1024px;margin: 0 auto;float: none;">
      <h1 style="font-size: 22px;width: 100%;margin-top:0px;border-bottom: 1px solid #ccc;border-top: 4px solid #3c499a;padding-bottom: 10px;padding-top: 10px;">Your New Password</h1>
      <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center" class="mailquote_table">
        <tbody>
          <tr>
            <td>
              <table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" style="margin-bottom:0;">
                <tbody>
                  <tr>
                    <td>
                      <table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
                        <tbody>
                          <tr>
                            <!-- Agent Logo-->
                            <td align="left" width="20%" valign="middle" style="padding-right:15px"><img src="<?=base_url()?>uploads/logo/logo.png" alt="Mazaya" width="130" style="width:auto;max-height:100px;"></td>
                            <td align="right" width="30%" valign="middle">
                              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                  <tr>
                                    
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </td>
                  </tr>
                </tbody>
              </table>
            </td>
          </tr>
          <tr>
            <td height="20"></td>
          </tr>
          <tr>
            <td>
              <p>Dear Staff,</p>
              <p>Based on your request, below is the password which has been auto generated for your account.</p>
              <p>Your Password is <b><?php echo $pass; ?></b></p> 
              <p>You can change your password after logging in using these credentials. Please keep changing your passwords for security reasons.</p>
              <p></p></br>
              <p>Regards,<br>
              Swingi Travels </p>
            </td>
          </tr>
          <tr>
            <td height="20"></td>
          </tr>
        </tbody>
      </table>
    </div>
  </body>
</html>