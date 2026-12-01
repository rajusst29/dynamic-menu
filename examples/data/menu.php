<?php

return [
    [ 
        'title'=>'Home',
        'url'=>'index.php',
    ],
    [ 
        'title'=>'Who We Are',
        'url'=>'whoweare.php',
    ],
    [ 
        'title'=>'What We Do',
        'url'=>'whatwedo.php',
    ],
    [ 
        'title'=>'Programs',
        'url'=>'programs.html',
        'children'=>[
            [   
                "title" => "UAV Ground Control Console",
                "url" => "uav-ground-control-console.php",
            ],
            [   
                "title" => "MWIR / SWIR Video Electronics",
                "url" => "swir-mwir-video-electronics.php",
            ],
            [   
                "title" => "Video Tracker",
                "url" => "video-tracker.php",                
            ],
        ],        
    ],
    [ 
        'title'=>'Discuss your requirement',
        'url'=>'mailto:raju.sst@starcominfotech.com',
        'target'=>'_blank',
    ],
    [ 
        'title'=>'Contact Us',
        'url'=>'contactus.php',
    ],
];