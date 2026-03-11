<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

include("view/header.php");
include("config/db-config.php");
require("function.php");
require("redirect.php");
require_once 'autoloadFunctions.php';

use citation\Author;
use citation\Citation;
use citation\User;
use citation\System;

// starting the session to store the user login
// Set session lifetime to 5 hours
$lifetime = 18000; // 5 hours 
ini_set('session.gc_maxlifetime', $lifetime);
session_set_cookie_params($lifetime);
session_start();
if (!isset($_SESSION['user'])) {
    changeLocation("auth.php");
}

// initializing the input data and error array
$erreur=$arrayName = array();
$login=$content=$auteur="";
$date=date("");

// creating the system object with data from the database
$citations = getAllCitations($conn);
$authors = getAllAuthors($conn);
$system = new System($authors, $citations);

// processing the form data and checking for errors
if(isset($_POST["step"])&& $_POST["step"]==1){
    $user = new User($_SESSION['user'], $_SESSION['email']);
    $content=htmlentities($_POST['citation']);
    $auteur=htmlentities($_POST['auteur']);
    $date=date(htmlentities($_POST['date']));

    try {
        $parsedInfo=Author::parse($auteur);
        $author = new Author($parsedInfo[0],$parsedInfo[1],$parsedInfo[2]);
        $citation = new Citation($content, $author, new DateTime($date), new DateTime(), $user);
    } catch (InvalidArgumentException $e) {
        $erreur['author']=$e->getMessage();
    }
    catch (NameException $e) {
        $erreur['author']=$e->getMessage();
    }
    catch (YearException $e) {
        $erreur['author']=$e->getMessage();
    }
    catch (ContentException $e) {
        $erreur['citation']=$e->getMessage();
    }
    catch (DateException $e) {
        $erreur['date']=$e->getMessage();
    }

    // adding the data to the db using the system if there are no errors in the input data
    if(count($erreur)==0) {
        try{
            $system->addCitation($conn, $citation);
        }
        catch(Exception $e){
            $erreur['bd']=$e->getMessage();
        }
    }
}
?>
               <header><h1>Formulaire de création de citations</h1></header>
                <form method="post" name="FrameCitation" action="<?php echo $_SERVER['PHP_SELF'];?>">
                  <table border="0" bgcolor="#ccccff" frame="above">
                    <tbody>
                        <tr>
                            <th><label for="citation">Citation</label></th>
                            <td><textarea cols="64" rows="5" name="citation"><?php echo $content;?></textarea></td>
                            <td><?php if(isset($erreur['citation'])) echo $erreur['citation'] ?></td> 
                        </tr>
                        <tr>
                            <th><label for="auteur">Auteur</label></th>
                            <td><input name="auteur" maxlength="128" size="64" value="<?php echo $auteur;?>" list="authors"/></td>
                            <td><?php if(isset($erreur['author'])) echo $erreur['author']?></td>                         
                        </tr>
                        <tr>
                            <th><label for="date">Date</label></th>
                            <td><input id="datePicker" name="date" type="date" value="<?php echo $date;?>"/></td>
                            <td><?php if(isset($erreur['date'])) echo $erreur['date'] ?></td> 
                        </tr>
                        <tr>                            
                            <td colspan="2" align="center">
                                <input type="hidden" name="step" value="1"/>
                                <input name="Envoyer" value="Enregistrer la citation" type="submit"><input type="button" value="Annuler" onclick="this.form.reset();"></td>
                                <td><?php if(isset($erreur['bd'])) echo $erreur['bd'] ?></td> 
                        </tr>
                    </tbody>
                  </table>

                <datalist id="authors">
                    <?php
                        foreach ($authors as $author) {
                            echo("<option value=\"".$author."\">");
                        }
                    ?>
                </datalist>
                </form>
            </article>
         <article>
        <h1>Liste des citations par auteur</h1>
        <?php echo buildAllAuhtor($conn);?>
        </article>
    </main>
        <script>
        function convertToISO(timebit) {
    timebit.setHours(0, -timebit.getTimezoneOffset(), 0, 0);
    // remove GMT offset
    var isodate = timebit.toISOString().slice(0,10);
    // format convert and take first 10 characters of result
    return isodate;
    }
        document.getElementById('datePicker').value = convertToISO(new Date());</script>
</body>
</html>