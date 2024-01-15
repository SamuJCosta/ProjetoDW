<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'login'],
                'rules' => [
                    [
                        'actions' => ['logout', 'login', 'register', 'submitlogin', 'submitregisto', 'submitcheckout','filme', 'checkout', 'recover'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['get'],
                    'login' => ['post'],
                    'login' => ['get']
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {   $this->view->params['session'] = 'true';
        $session = Yii::$app->session;
        $session->open();
        $user_logged = $session->get('user_id');
        $session->close();

        if( $user_logged ) {
            $this->view->params['session'] = true;
        } else{
            $this->view->params['session'] = false ;
        }

        $this->view->params['action'] = 'index';

        $model = new LoginForm(); 
        $movies = $model->getMovies(); 

        $this->view->params['movies'] = $movies;
        return $this->render('index');
    }

    public function actionSubmitlogin()
    {   
        $model = new LoginForm();  
        $this->view->params['action'] = 'login';
        $password = Yii::$app->request->post('password');
        $email = Yii::$app->request->post('email');
        $result = $model->login( $password, $email); 
            if( $result )  {
                $this->view->params['action'] = 'index';
                $this->view->params['session'] = true; 
                $session = Yii::$app->session;
                $session->open();
                $session->set('user_id', $result[0]['idusuario']);
                $session->close();

                return $this->redirect(['/']);
            }
    }

    public function actionLogin()
    {   
        $model = new LoginForm(); 
        $this->view->params['action'] = 'login';
        $password = Yii::$app->request->post('password');
        $email = Yii::$app->request->post('email');
            if( $model->login( $password, $email) ) {
                return $this->render('index');
            } else {
                $this->view->params['action'] = 'login';
                return $this->render('login');
            }
        

    }

    public function actionRegister()
    {       
        $this->view->params['action'] = 'register';
        return $this->render('register');
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        $session = Yii::$app->session;
        $session->open();
        $session->set('user_id', false);
        $session->close();

        return $this->redirect(['/']);
    }

    public function actionSubmitregisto()
    {   
        $model = new LoginForm(); 
        $password = Yii::$app->request->post('password');
        $email = Yii::$app->request->post('email');
        $nome = Yii::$app->request->post('nome');
        $nome_ultimo = Yii::$app->request->post('nome_ultimo');
            
            if( $model->create_user( $password, $email, $nome, $nome_ultimo) ) {
                $this->view->params['action'] = 'index';
                $this->view->params['session'] = 'true';
                $session = Yii::$app->session;
                $session->open();
                $session->set('user_id', true);
                $session->close();

                return $this->redirect(['/']);
            }
    }


    public function actionFilme()
    {   
        $this->view->params['action'] = 'filme';
        $id=  Yii::$app->request->get('id');
        $model = new LoginForm(); 
        $movie = $model->getMovieById($id); 
        $atores = $model->getAtoresById($id);
        $session = Yii::$app->session;
        $session->open();
        $user_logged = $session->get('user_id');
        $session->close();
        if($user_logged) {
            $this->view->params['session'] = true;
        }
        $this->view->params['movie'] = $movie;
        $this->view->params['atores'] = $atores;
        return $this->render('filme');
    }

    public function actionCheckout()
    {   
        $this->view->params['action'] = 'checkout';
        $id=  Yii::$app->request->get('id');
        $model = new LoginForm(); 
        $movie = $model->getMovieById($id);
        $this->view->params['movie'] = $movie;
        return $this->render('checkout');
    }

    public function actionRecover()
    {       
        $this->view->params['action'] = 'recover';
        return $this->render('recover');
    }
    

    public function actionSubmitcheckout()
    {   
        $model = new LoginForm(); 
        $id = Yii::$app->request->post('filme');
        $session = Yii::$app->session;
        $session->open();
        $user_logged = $session->get('user_id');
        $session->close();
        $model->saveCar($id, $user_logged);
        return $this->redirect(['/']);
    }
}   

