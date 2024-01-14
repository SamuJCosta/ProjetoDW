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
                        'actions' => ['logout', 'login', 'register', 'submitlogin', 'submitregisto'],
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
    {                $this->view->params['session'] = 'true';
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
            echo "index"; 
            echo Yii::$app->user->isGuest; 
    
            return $this->render('index');

 

    }

    public function actionSubmitlogin()
    {   
        $model = new LoginForm(); 

        echo "login"; 
        $this->view->params['action'] = 'login';
        $password = Yii::$app->request->post('password');
        $email = Yii::$app->request->post('email');
            if( $model->login( $password, $email) ) {
                $this->view->params['action'] = 'index';
                $this->view->params['session'] = 'true';
                $session = Yii::$app->session;
                $session->open();
                $session->set('user_id', true);
                $session->close();

                return $this->redirect(['/']);
            }
    }

    public function actionLogin()
    {   
        $model = new LoginForm(); 

        echo "login"; 
        $this->view->params['action'] = 'login';
        $password = Yii::$app->request->post('password');
        $email = Yii::$app->request->post('email');
            if( $model->login( $password, $email) ) {
                return $this->render('index');
            } else {
                echo "heeeeeeeeeeeeeeeeeeee"; 
                $this->view->params['action'] = 'login';
                return $this->render('login');
            }
        

    }

    public function actionRegister()
    {       
        echo "register"; 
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
}   

