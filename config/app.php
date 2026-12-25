<?php
return ['name'=>'Empty Chair Guidance Studio',
 'base'=>getenv('EC_BASE') ?: '/empty-chair/',   // production: '/'
 'phone'=>'9103456767','whatsapp'=>'919103456767', // VERIFY with client
 'popup_seconds'=>60,
 'site'=>'', // live domain, e.g. https://yourdomain.com
 'db'=>['dsn'=>'mysql:host=localhost;dbname=empty_chair_db;charset=utf8mb4','user'=>'root','pass'=>'']];
