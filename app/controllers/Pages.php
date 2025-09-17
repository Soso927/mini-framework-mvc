<?php

class Pages extends Controller {
    protected $userModel;
    public function __construct(){
        $this->userModel = $this->model('User');
    }

    public function index() {
        $users = $this->userModel->getUsers();

        $data = [
            'title' => 'Home page',
            'name' => 'toto',
            'users' => $users
        ];
        $this->view('pages/index', $data);
    }

   public function about(): void {
    // on passe un titre à la vue
    $this->view('pages/about', ['title' => 'À propos']);
}


}