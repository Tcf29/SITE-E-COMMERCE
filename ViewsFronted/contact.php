 <!-- Formulaire de contact -->
    <div class="container">
        <form action="ADMIN/CONTROLLER/sendEmail.php" method="POST" id="contact-form" >
        <h3>ENTRE EN CONTACT</h3>
        <input type="text" id="nom" name="nom" placeholder="Entrer votre nom" required><br><br>

        <input type="email" id="email" name="email" placeholder="Saisissez votre email" required><br><br>

        <input type="text" id="telephone" name="subject" placeholder="Entrer le sujet de votre préoccupation" required><br><br>

        <textarea id="message" name="message" placeholder="Saisissez votre message" rows="5" cols="60" required></textarea><br><br>
       <div class="text-center pb-5">
         <button class="btn btn-success btn-lg w-75">ENVOYER</button>
       </div>
    </form>
    </div>

    <!-- Fin Formulaire de contact -->