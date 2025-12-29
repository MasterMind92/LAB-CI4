<?php

namespace App\Controllers;

use App\Models\User;



class Home extends BaseController
{

    public function __construct()
    {
        helper(['url','form','notif']);
        $this->transactionsModel = model("Transactions");
        $this->userModel = model("User");
        $this->session = session();
        $this->request = service('request');
        $this->validation = service('validation');
    } 


    public function index()
    {
        return view('auth-login-basic');
    }

    public function login()
    {
        helper(['form']);

        // VALIDATION RULES
        $rules = [
            'email' => [
                'label'  => 'Email',
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'Email is required.',
                    'valid_email' => 'Email format is invalid.'
                ]
            ],
            'password' => [
                'label'  => 'Password',
                'rules'  => 'required|min_length[4]|alpha_numeric_punct',
                'errors' => [
                    'required'    => 'Password is required.',
                    'min_length'  => 'Password must be at least 4 characters.',
                    'alpha_numeric_punct' => 'Password must include uppercase, lowercase, number, and special character.'
                ]
            ]
        ];

        // Run validation
        if (! $this->validate($rules)) {
            return redirect()->back()
                             ->with('msg', $this->validator->listErrors())
                             ->withInput();
        }

        // Retrieve validated input
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new User();

        // 1. Search user by email 
        $user = $userModel->where('user_login', $email)->first();

        if (!$user) {
            return redirect()->back()->with('msg', 'Email not found');
        }

        // 2. Verify password with secure hashing
        // if ( md5($password) != $user['user_password']) {
        //     return redirect()->back()->with('msg', 'Invalid password');
        // }

        // 2.1 User n'est pas un forunisseur
        // if ( $user['frs_id'] == NULL ) {
        //     return redirect()->back()->with('msg', 'Invalid Profile');
        // }

        // 2.1.1 If login_attempt > 0 → ACTIVE ACCOUNT
        if ($user['nombre_tentative'] > 0) {

            // recuperer les infos du fourniseurs
            // $user = $userModel->where('user_login', $email)->join("fournisseur","user.frs_id = fournisseur.frs_id")->first();

            // if(!$user){
            //     return redirect()->back()->with('msg', 'Fournisseur Invalide');
            // }    
            // var_dump($user);exit;
            // Update "user_connected" from 0 → 1
            $userModel->update($user['user_id'], [
                'user_connected' => 0
            ]);

            session()->set($user);

            // Redirect to landing page
            return redirect()->to('/dashboard');
        }

        // 2.1.2 If login_attempt = 0 → BLOCKED ACCOUNT
        if ($user['nombre_tentative'] == 0) {
            return redirect()->back()->with('msg', 'Your account is blocked. Please contact support.');
        }
    }

    public function logout(){

        $user = session()->get("user");

        $user_obj = new User();

        $user_obj->update($user['user_id'], [
            'user_connected' => 0
        ]);

        session()->destroy();

    }
    
    public function dashboard()
    {
        // var_dump($_SESSION);exit;
        // recuperer la variable de session
        $session = session();
        // recuperer la requete
        $request =  service('request');
        //recuperation du model transactions
        $transactions =  model("Transactions");
        //initialisation des valeur par defaut
        $default = [
            "min_date"=> date("Y-m-d",strtotime("yesterday")),
            "max_date"=>date("Y-m-d"),
            "status"=>"0",
            "periode"=>"Jour",
        ];
        // initialisation des valeurs en session
        $session->set($default);
        // avec une periode par defaut
        // afficher les chiffres resumes 
        $succes = $transactions->chiffres_resumes($request->getPost('min_date'),$request->getPost('max_date'),"SUCCESS",0,0,0);
        // recuperation des transactions a echec
        $echec = $transactions->chiffres_resumes($request->getPost('min_date'),$request->getPost('max_date'),"FAILED",0,0,0);
        // recuperation du total des transactions 
        $total = $transactions->chiffres_resumes($request->getPost('min_date'),$request->getPost('max_date'),NULL,0,0,0);

        // var_dump($succes,$echec,$total);exit;

        return view('pages/dashboard',["succes"=>$succes,"echec"=>$echec,"total"=>$total,"page"=>"dashboard"]);
    }

    public function search_dashboard()
    {   
        // var_dump($_SESSION);exit;
        // recuperer la variable de session
        $session = session();
        // recuperer la requete
        $request =  service('request');
        //recuperation du model transactions
        $transactions =  model("Transactions");
        //initialisation des valeur par defaut
        $data = [
            "min_date"=> $request->getPost('min_date'),
            "max_date"=> $request->getPost('max_date'),
            "status"=> $request->getPost('status'),
            "periode"=> $request->getPost('periode'),
        ];
        // initialisation des valeurs en session
        $session->set($data);
        // avec une periode par defaut
        // afficher les chiffres resumes 
        // recuperation des transactions a succes
        $succes = $transactions->chiffres_resumes($request->getPost('min_date'),$request->getPost('max_date'),"SUCCESS",0,0,0);
        // recuperation des transactions a echec
        $echec = $transactions->chiffres_resumes($request->getPost('min_date'),$request->getPost('max_date'),"FAILED",0,0,0);
        // recuperation du total des transactions 
        $total = $transactions->chiffres_resumes($request->getPost('min_date'),$request->getPost('max_date'),NULL,0,0,0);

        return view('pages/dashboard',["succes"=>$succes,"echec"=>$echec,"total"=>$total,"page"=>"dashboard"]);
    }

    public function forgot()
    {
        return view('auth-forgot-password-basic');
    }

    public function sendResetLink()
    {
        
        // var_dump($_POST);

        $email = $this->request->getPost('email');
 
        $userModel = new User();
        // 1. Search user by email
        $user = $userModel->where('user_login', $email)->first();
        
        if (!$user) {
            return redirect()->back()->with('msg', 'Aucun compte trouvé avec cet email.');
        }
 
        // Generate token
        $token = bin2hex(random_bytes(32));
 
        $userModel->where('user_login', $email)
                ->set([
                    'reset_token'   => $token,
                    'reset_expires' => date('Y-m-d H:i:s', strtotime('+1 hour'))
                ])->update();
                    
        // Send email
        $resetLink = url_to('forgot.password.modif', $token);

        // var_dump($resetLink,$user,$token);exit;

        $message = " <p>Bonjour, </p>
        <span>Votre veuillez cliquer sur le lien ci dessous pour votre réinitialisation à la plateforme SICAP </span> <br />
        <span><b> Email</b> : ".$email." </span> <br />
        <span><b> Lien de Réinitialisation</b> : ".$resetLink." </span> <br />
        <span>Cordialement, </span> <br /> <br /><br /> <br />   
        <p>L'équipe  SICAP</p>
        <p>Cet e-mail a été envoyé automatiquement. Merci de ne pas y répondre. Ce message est un e-mail du service  SICAP</p>";
                    

        $mail = send_mail_emetteur( "developer@sycapay.com","Réinitialisation du mot de passe", $message,$email,NULL);

        $mail_response = send_mail($mail);
        
        var_dump($resetLink,$user,$token,$mail,$mail_response,!$mail_response);exit;
        
        if (!$mail_response) {
            return redirect()->back()->with('msg', 'Erreur lors de l\'envoi de l\'email. Veuillez réessayer plus tard.');
        }

        return redirect()->back()->with('msg', 'Email envoyé, vérifiez votre boîte mail.');
    }

    public function resetPasswordForm($token)
    {
        $userModel = new User();
        $user = $userModel->where('reset_token', $token)
                        ->where('reset_expires >=', date('Y-m-d H:i:s'))
                        ->first();
 
        if (!$user) {
            return redirect()->to('/')->with('msg', 'Lien invalide ou expiré.');
        }
        
        //
        return view('reset-password', ['token' => $token,"user_login"=>$user['user_login']]);
    }

    public function updatePassword()
    {
        
        $token = $this->request->getPost('token');
        $password = $this->request->getPost('mdp');
        $confpassword = $this->request->getPost('confmdp');
        
        if ($password != $confpassword) {
            return redirect()->back()->with('msg', 'Les mots de passe ne sont pas identiques');
        }
        
        $userModel = new User();
        $user = $userModel->where('reset_token', $token)->first();
        
 
        if (!$user) {
            return redirect()->to('/')->with('msg', 'Token invalide.');
        }
 
        $userModel->update($user['user_id'], [
            'password' => md5($password),
            'reset_token' => null,
            'reset_expires' => null
        ]);

        // var_dump($user,$password,$confpassword);exit;
 
        return redirect()->to('/')->with('msg', 'Mot de passe réinitialisé.');
    }

    public function search_transactions()
    {
        return view('reset-password',["user_login"=>"marc.dalo@sycapay.com","token"=>"7c21b815bd668dd5d09fa647eeaacf70c73ac8b4e1bfbdd85d750395b2c42eef"]);
    }
}
