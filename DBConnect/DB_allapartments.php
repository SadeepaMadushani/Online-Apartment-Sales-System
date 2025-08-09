<?php
            require "config.php";
            global $con;
            $sql = "SELECT a_id,a_city,a_price,a_availability,a_img FROM apartments";


            $result= $con->query($sql);
            if($result->num_rows>0){
                while($row=$result->fetch_assoc()){

                    echo '<form method="POST">';
                    echo '<input type="hidden" name="send_aid" value="'.$row["a_id"].'">';
                    echo '<button type="submit" class="allapartments_button">';

                        // image container
                        echo '<div class="allapartments_mini_img_container">';

                        {
                            if($row["a_img"]==NULL)
                        {
                            echo '<img src="images/noimage.jpg" alt="apartment image" class="allapartments_mini_img">';
                            
        
                        }
                        else{
                            echo '<img src="images/apartmentimages/'.$row['a_img'].'" alt="apartment image" class="allapartments_mini_img">';
        
                        }
                    }

                            

                        echo '</div>';

                        // text container
                        echo '<div class="allapartments_mini_txt_container">';
                            echo '<h5>'.$row["a_id"].'</h4><br>';
                            echo '<h4>Price:'.$row["a_price"].'</h4><br>';
                            echo '<h4>City:'.$row["a_city"].'</h4><br>';
                            echo '<h4>Availability:'.$row["a_availability"].'</h4>';
                        echo '</div>';

                    echo '</button>';




                    echo '</form>';
                }
            }

            {
            if(isset($_POST['send_aid'])){
                $aidtmp=$_POST['send_aid'];
                $_SESSION['session_aid']= $aidtmp;
                echo '<script>window.location.href="apartment.php"</script>';
                
            }
        }


            $con->close();
            ?>