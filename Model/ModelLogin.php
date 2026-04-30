<?php

namespace Model;
use Controller\MailVerify;
use Logger\LogLoggin;
use PHPMailer\PHPMailer\PHPMailer;

class ModelLogin extends Operation
{
    private $email;
    private $password;
    public function __construct($email,$password)
    {
        parent::__construct();
        $this->email = $email;
        $this->password = $password;
    }
    public function Execute()
    {
        $sql = "SELECT id, email, password, role FROM users WHERE email = ? AND is_active=1";
        if($stmt= $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->email);

            if($stmt->execute() && $stmt->rowCount() == 1){
                $res= $stmt->fetch();

                if(md5($this->password) == $res["password"]){
                    return $res;
                }else{
                    $log = new LogLoggin($this->email);

                    if($log->LogWrite()){

                        $sql = "UPDATE users SET is_active=0 WHERE email = ? ";
                        if($stmt= $this->db->prepare($sql)){
                            $stmt->bindParam(1, $this->email);
                            $stmt->execute();
                            $token  = MailVerify::tokenGenerate();
                            $id=NULL;
                            $sqlid = "SELECT id FROM users WHERE email = ?";
                            if($stmt= $this->db->prepare($sqlid)) {
                                $stmt->bindParam(1, $this->email);
                                $stmt->execute();
                                $id=$stmt->fetch();
                                $id = $id["id"];
                            }

                            $man = Manager::Instance();
                            if($id && $man->ExecuteOP(new ModelVerifyAdd($token, $id))){


                                try {
                                    $mail = new PHPMailer(true);
                                    $mail->isSMTP(); // Set mailer to use SMTP
                                    $mail->Host = 'smtp.gmail.com'; // Specify SMTP server
                                    $mail->Port = 587; // Specify SMTP port
                                    $mail->SMTPAuth = true; // Enable SMTP authentication
                                    $mail->Username = 'djokovicnemanja239@gmail.com'; // SMTP username
                                    $mail->Password = 'bvpf ddip mrcj dabw';
                                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption

                                    $mail->setFrom('djokovicnemanja239@gmail.com', 'Nutricio');
                                    $mail->addAddress($this->email, 'Recipient Name'); // Add a recipient
                                    $mail->Subject = 'Subject of the Email';
                                    $mail->isHTML(true); // Set email format to HTML
                                    $mail->Body = "3 puta ste ukucali pogresnu lozinku, pratite link da aktivirate nalog <a href='http://localhost/verify?token=$token'>Link</a>";
                                    $mail->AltBody = 'This is the plain text message body';

                                    $mail->send();
                                    echo $mail->ErrorInfo;
                                    echo 'Message has been sent';
                                } catch (\Exception $e) {
                                    $this->db->rollBack();
                                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";

                                    // Log the error to a file
                                    @$file = fopen("Logger/Login.txt", "a+");
                                    fwrite($file, "Mailer Error: " . $mail->ErrorInfo . "\n");
                                    fclose($file);
                                }



                            }


                        }
                    }
                }

            }else{

            }

        }
        return false;
    }

}