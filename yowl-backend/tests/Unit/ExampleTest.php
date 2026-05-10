<?php

test('home page successful displayed', function () {
   $result = $this->get('/');
 
   expect($result)->assertStatus(200);
});