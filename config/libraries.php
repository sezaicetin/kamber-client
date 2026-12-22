<? 
$libs_header =  [

	'kamber' => [
        'cdn' => [
            'css'   => [
				[
					'href'	=>	'https://cdn.materialdesignicons.com/4.5.95/css/materialdesignicons.min.css',
					'rel'	=>	'stylesheet'
                ],
                [
					'href'	=>	'https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css',
					'rel'	=>	'stylesheet'
                ],
                [
                    'href'  =>  'https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-bs4.css',
                    'rel'   =>  'stylesheet'
                ] ,
                [
                    'href'  =>  'https://cdn.3xkod.com/bootstrap/scss/bootstrap-tagsinput.css',
                    'rel'   =>  'stylesheet',
                ]
                
            ],
            'js'    => [
                
            ],   
        ],
        'assets' => [
            'css'   => [
                '/assets/css/reset.css',
				'/assets/css/main.css?v='.microtime(),
				'/assets/css/sanalpos.css?v='.microtime(),
            ],
            'js'    => [
				'/assets/js/common/theme.js?v='.microtime(),
			],   
        ] 
    ],
    'loginform' => [
        'cdn' => [
            'css'   => [],
            'js'    => [
                [
                    'src' => 'https://kit.fontawesome.com/848b268776.js',
                    'crossorigin' => 'anonymous'
                ],            
            ],   
        ],
        'assets' => [
            'css'   => [
                '/assets/css/reset.css',
                '/assets/css/main.css?v='.microtime(),
            ],
            'js'    => [
                '/assets/js/common/theme.js?v='.microtime(),
            ],   
        ] 
    ],
	'dashboard' => [
        'cdn' => [
            'css'   => [
				[
					'href'	=>	'https://cdn.materialdesignicons.com/4.5.95/css/materialdesignicons.min.css',
					'rel'	=>	'stylesheet'
				],      
            ],
            'js'    => [   
            ],   
        ],
        'assets' => [
            'css'   => [
                '/assets/css/reset.css',
				'/assets/css/main.css?v='.microtime()
            ],
            'js'    => [
				'/assets/js/common/theme.js?v='.microtime(),
			],   
        ] 
    ],

	'payment/index' => [
        'cdn' => [
            'css'   => [
				[
					'href'	=>	'https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css',
					'rel'	=>	'stylesheet'
                ],
                [
					'href'	=>	'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap',
					'rel'	=>	'stylesheet'
                ],
                [
                    'href'  =>  'https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css',
                    'rel'   =>  'stylesheet'
                ] ,                
            ],
            'js'    => [ 

            ],   
        ],
        'assets' => [
            'css'   => [ 
				[
					'href' 	=>	'/assets/css/payment.css?v='.microtime(),
					'rel'	=>	'stylesheet'
				]                
            ],
            'js'    => [ 
                '/assets/js/common/theme.js?v='.microtime(),
            ],   
        ] 
    ],  

	'payment/success' => [
        'cdn' => [
            'css'   => [
				[
					'href'	=>	'https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css',
					'rel'	=>	'stylesheet'
                ],
                [
					'href'	=>	'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap',
					'rel'	=>	'stylesheet'
                ],
                [
                    'href'  =>  'https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css',
                    'rel'   =>  'stylesheet'
                ] ,                
            ],
            'js'    => [ ],   
        ],
        'assets' => [
            'css'   => [ 
				[
					'href' 	=>	'/assets/css/payment_result.css?v='.microtime(),
					'rel'	=>	'stylesheet'
				]                
            ],
            'js'    => [ 
                '/assets/js/common/theme.js?v='.microtime(),
            ],   
        ] 
    ], 

	'payment/error' => [
        'cdn' => [
            'css'   => [
				[
					'href'	=>	'https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css',
					'rel'	=>	'stylesheet'
                ],
                [
					'href'	=>	'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap',
					'rel'	=>	'stylesheet'
                ],
                [
                    'href'  =>  'https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css',
                    'rel'   =>  'stylesheet'
                ] ,                
            ],
            'js'    => [ ],   
        ],
        'assets' => [
            'css'   => [ 
				[
					'href' 	=>	'/assets/css/payment_result.css?v='.microtime(),
					'rel'	=>	'stylesheet'
				]                
            ],
            'js'    => [
                '/assets/js/common/theme.js?v='.microtime(),
             ],   
        ] 
    ], 

	'ajax' => [
        'cdn' => [],
        'assets' => [],   
    ],
];


$libs_footer =  [

	'kamber' => [
        'cdn' => [
            'js'    => [
                'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.bundle.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.11/js/bootstrap-select.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js',
                'https://cdn.3xkod.com/bootstrap/js/bootstrap-inputmask.min.js',
                // 'https://cdnjs.cloudflare.com/ajax/libs/air-datepicker/2.2.3/js/datepicker.min.js',
                'https://cdn.3xkod.com/bootstrap/js/datepicker.js',
                'https://cdn.3xkod.com/bootstrap/js/i18n/datepicker.tr.js',
                [
                    'src' => 'https://cdn.3xkod.com/Notiflix-1.9.1/notiflix-1.9.1.js',
                    'type' => 'text/javascript'
                ],
                [
                    'src' => 'https://kit.fontawesome.com/848b268776.js',
                    'crossorigin' => 'anonymous'
                ],
				'https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.19/js/jquery.dataTables.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.19/js/dataTables.bootstrap4.min.js',
                [
                    'src'   =>  'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js',
                    'type' => 'text/javascript'
                ],
                //'https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-bs4.min.js',
                //'https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/lang/summernote-tr-TR.js',
                'https://cdn.ckeditor.com/ckeditor5/34.0.0/classic/ckeditor.js',
                'https://cdn.ckeditor.com/ckeditor5/34.0.0/classic/translations/tr.js',
                //'https://cdn.ckeditor.com/ckeditor5/34.0.0/classic/translations/en.js',
                //'https://cdn.ckeditor.com/ckeditor5/34.0.0/classic/translations/de.js',
                //'https://cdn.ckeditor.com/ckeditor5/34.0.0/classic/translations/ru.js',
                //'https://ckeditor.com/apps/ckfinder/3.5.0/ckfinder.js',


                //'https://cdn.ckeditor.com/ckeditor5/34.0.0/balloon/ckeditor.js',
                //'https://cdn.ckeditor.com/ckeditor5/34.0.0/balloon-block/ckeditor.js',
                //'https://cdn.ckeditor.com/ckeditor5/34.0.0/inline/ckeditor.js',
                //'https://cdn.ckeditor.com/ckeditor5/34.0.0/decoupled-document/ckeditor.js'
            ],     
        ],
        'assets' => [
            'js'    => [
                [
                    'src' => '/assets/js/common/main.js?v='.microtime(),
                    'type' => 'text/javascript'
                ],
                [
                    'src' => '/assets/js/common/kamber.js?v='.microtime(),
                    'type' => 'text/javascript'
                ],   
                [
                    'src' => '/assets/js/common/modal_operation.js?v='.microtime(),
                    'type' => 'text/javascript'
                ],  
                [
                    'src' => '/assets/js/common/datatable.js?v='.microtime(),
                    'type' => 'text/javascript'
                ],                    
            ],   
        ] 
    ],
    'loginform' => [
        'cdn' => [
            'js'    => [
                'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.bundle.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.11/js/bootstrap-select.min.js',
				'https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js',
				[
                    'src' => 'https://cdn.3xkod.com/Notiflix-1.9.1/notiflix-1.9.1.js',
                    'type' => 'text/javascript'
                ],    
            ],   
        ],
        'assets' => [
            'js'    => [             
                [
                    'src' => '/assets/js/common/login.js?v=1',
                    'type' => 'text/javascript'
                ], 
            ],   
        ] 
    ],   

	'dashboard' => [
        'cdn' => [
            'js'    => [
                'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.bundle.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.11/js/bootstrap-select.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js',
                [
                    'src' => 'https://cdn.3xkod.com/Notiflix-1.9.1/notiflix-1.9.1.js',
                    'type' => 'text/javascript'
                ],
                [
                    'src' => 'https://kit.fontawesome.com/848b268776.js',
                    'crossorigin' => 'anonymous'
                ],
                //'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js',

                'https://cdn.3xkod.com/bootstrap/js/bootstrap-inputmask.min.js',
                'https://cdn.3xkod.com/bootstrap/js/datepicker.js',
                'https://cdn.3xkod.com/bootstrap/js/i18n/datepicker.tr.js',

				'https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.19/js/jquery.dataTables.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.19/js/dataTables.bootstrap4.min.js',
                [
                    'src'   =>  'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js',
                    'type' => 'text/javascript'
                ],
                'https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote-bs4.min.js',
                'https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/lang/summernote-tr-TR.js',                
                
            ],     
        ],
        'assets' => [
            'js'    => [
                [
                    'src' => '/assets/js/common/main.js?v='.microtime(),
                    'type' => 'text/javascript'
                ],
                [
                    'src' => '/assets/js/common/kamber.js?v='.microtime(),
                    'type' => 'text/javascript'
                ],   
                [
                    'src' => '/assets/js/common/modal_operation.js?v='.microtime(),
                    'type' => 'text/javascript'
                ],  
                [
                    'src' => '/assets/js/common/datatable.js?v='.microtime(),
                    'type' => 'text/javascript'
                ],  
            ],   
        ] 
    ],    

    'payment/index' => [
        'cdn' => [
            'js'    => [
                [
                    'src' => 'https://code.jquery.com/jquery-2.2.4.min.js',
                    'type' => 'text/javascript'
                ],
                [
                    'src' => 'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js',
                    'type' => 'text/javascript'
                ],
                [
                    'src'   =>  'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js',
                    'type' => 'text/javascript'
                ],
            ],     
        ],
        'assets' => [
            'js'    => [
                [
                    'src' => '/assets/js/payment.js?v='.microtime(),
                    'type' => 'text/javascript'
                ],
            ],   
        ] 
    ],

    'payment/success' => [
        'cdn' => [
            'js'    => [
                [
                    'src' => 'https://code.jquery.com/jquery-2.2.4.min.js',
                    'type' => 'text/javascript'
                ],
                [
                    'src' => 'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js',
                    'type' => 'text/javascript'
                ],
                [
                    'src'   =>  'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js',
                    'type' => 'text/javascript'
                ],
            ],     
        ],
        'assets' => [ ] 
    ],

    'payment/error' => [
        'cdn' => [
            'js'    => [
                [
                    'src' => 'https://code.jquery.com/jquery-2.2.4.min.js',
                    'type' => 'text/javascript'
                ],
                [
                    'src' => 'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js',
                    'type' => 'text/javascript'
                ],
                [
                    'src'   =>  'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js',
                    'type' => 'text/javascript'
                ],
            ],     
        ],
        'assets' => [ ] 
    ],

	'ajax' => [
        'cdn' => [],
        'assets' => []
    ],    
   
];
?>