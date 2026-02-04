<form method="post">
        <label for="nom">nom</label>
        <input type="text" id="nom" name="nom">
        <label for="prenom">prenom</label>
        <input type="text" name="prenom">
        <fieldset>
            <legend>
                Sexe:
            </legend>
            <div>
                <label for="homme">Homme</label>
                <input type="radio" id="homme" name="sexe" value="m" checked />
            </div>          
            <div>
                <label for="femme">Femme</label>
                <input type="radio" id="femme" name="sexe" value="f" />
            </div>
        </fieldset>
        <fieldset>
            <legend>
                Statut marital:
            </legend>
            <div>
                <label for="marie">Marié</label>
                <input type="radio" id="marie" name="statutmarital" value="1" checked />
            </div>          
            <div>
                <label for="pamarie">Pas marié</label>
                <input type="radio" id="pamarie" name="statutmarital" value="0" />
            </div>
        </fieldset>
        <label for="age">Age</label>
        <input type="number" id="age" name="age" id="">
        <button type="submit">Envoyer</button>
</form>