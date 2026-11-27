<?php

class HomeController
{

//-------------------------------------------------------------------------------//
//    01 - AFFICHAGE DES PAGES SANS BESOIN D'ÊTRE CONNECTE                       //
//-------------------------------------------------------------------------------//

    // Affichage de la page d'accueil.
    //Fonction qui récupère les 4 derniers livres et les transmet à la page d'accueil.
    public function home()
    {
        $bookManager = new BookManager();
        $select = "books.*, users.pseudo";
        $join = "INNER JOIN users ON books.user_id = users.id";
        $where = "availability = 1";
        $orderBy = "ORDER BY id";
        $quantity = "DESC LIMIT 4";
        $last4Books = $bookManager->getBooksByParameters($select, $join, $where, $orderBy, $quantity);

        //on charge la vue avec les données
        ob_start();
        require TEMPLATE_VIEW_PATH . 'home.php';
        $content = ob_get_clean();

        // On affiche le template principal.
        require TEMPLATE_VIEW_PATH . 'main.php';
    }

    //Affichage de la page bookListings
    public function booksListing()
    {
        // on instancie le manager
        $bookManager = new BookManager();

        //Récupère les infos de la searchbar
        $search = trim($_GET['q'] ?? '');

        //Lancement de la méthode adaptée en fonction de la recherche
        $select = "books.*, users.pseudo";
        $join = "INNER JOIN users ON books.user_id = users.id";
        $orderBy = "ORDER BY id";
        $quantity = "DESC";

        if ($search !== '') {
            $where = "availability = 1 AND (title LIKE '%" . $search . "%' OR author LIKE '%" . $search . "%')";
        } else {
            //On défini les paramètres de la méthode.
            $where = "availability = 1";
        }

        $books = $bookManager->getBooksByParameters($select, $join, $where, $orderBy, $quantity);

        //on charge la vue avec les données
        ob_start();
        require TEMPLATE_VIEW_PATH . 'booksListing.php';
        $content = ob_get_clean();

        // On affiche le template principal.
        require TEMPLATE_VIEW_PATH . 'main.php';
    }


    //Affichage de la page bookDetails
    public function bookDetails()
    {
        //Récupère l'id du livre sur lequel le user à cliqué
        $id = Utils::request("id", -1);
        
        //on instancie le manager
        $bookManager = new BookManager();

        //on récupère le livre
        $book = $bookManager->getBookById($id);

        //on vérifie que le livre existe
        if ($book === null) {
            echo "Livre introuvable.";
            return;
        }

        //on charge la vue avec les données
        ob_start();
        require TEMPLATE_VIEW_PATH . 'bookDetails.php';
        $content = ob_get_clean();

        // On affiche le template principal.
        require TEMPLATE_VIEW_PATH . 'main.php';
    }

    // Récupère les infos d'un utilisateur et charge la page
    public function userProfile()
    {
        $id = Utils::request("id", -1);
        
        //on instancie le manager
        $userManager = new UserManager();
        //Récupère l'id du user et vérifie s'il existe.
        $user = $userManager->getUserById($id);
        if ($user === null) {
            header('Location: index.php?page=booksListing');
            return;
        }
        //Get user pseudo
        $userPseudo = $user->getPseudo();
        //Get user email
        //Get user profile picture
        $userProfilePicture = $user->getProfilePicture();

        //get the number of books owned by the user
        $bookManager = new BookManager();
        $booksCount = $bookManager->getBooksCountByUserId($id);

        //Get books owned by the user
        $userBooks = $bookManager->getBooksByUserId($id);

        //Get user time since subscription
        $timeSinceSubscription = $user->getTimeSinceSubscription();

        //on vérifie que le user existe
        if ($user === null) {
            echo "Utilisateur introuvable.";
            return;
        }

        //on charge la vue avec les données
        ob_start();
        require TEMPLATE_VIEW_PATH . 'userProfile.php';
        $content = ob_get_clean();

        // On affiche le template principal.
        require TEMPLATE_VIEW_PATH . 'main.php';
    }

}