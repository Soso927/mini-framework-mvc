<?php
class Core {
    protected $currentController = 'Pages';
    protected $currentMethod     = 'index';
    protected $params            = [];

    public function __construct() {
        // On ne fait plus le routing ici,
        // tout passera désormais par run()
    }

    /**
     * Démarre le router : instancie le contrôleur, appelle la méthode, etc.
     */
    public function run() {
        // 1) Récupère l’URL
        $url = $this->getUrl();

        // 2) Controller personnalisé ? pages => Pages.php
        if ($url !== null && file_exists(__DIR__ . '/../controllers/' . ucwords($url[0]) . '.php')) {
            $this->currentController = ucwords($url[0]);
            array_shift($url);
        }

        // 3) Charge le contrôleur
        require_once __DIR__ . '/../controllers/' . $this->currentController . '.php';
        $this->currentController = new $this->currentController;

        // 4) Méthode personnalisée ? index() par défaut
        if (isset($url[0]) && method_exists($this->currentController, $url[0])) {
            $this->currentMethod = $url[0];
            array_shift($url);
        }

        // 5) Paramètres
        $this->params = $url ? array_values($url) : [];

        // 6) Exécution de la méthode demandée
        call_user_func_array(
            [$this->currentController, $this->currentMethod],
            $this->params
        );
    }

    /**
     * Extrait et nettoie la partie "url" de la query string
     * Ex: ?url=pages/about/3  → ['pages','about','3']
     */
    protected function getUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return null;
    }
}
