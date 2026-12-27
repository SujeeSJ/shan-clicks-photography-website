<?php for($i=0;$i<80;$i++){$r=sc_setup_step($i); if(is_wp_error($r)){echo $r->get_error_message();break;} if($r["done"]>=$r["total"])break;} echo $r["label"],"\n";
