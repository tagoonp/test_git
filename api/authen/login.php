<?php 
if(isset($_REQUEST['state'])){
    switch ($_REQUEST['state']) {
        case 'login':
            # code...
            break;
        case 'register':
            # code...
            break;
        case 'forgot_password':
            # code...
            break;
        case 'reset_password':
            # code...
            break;
        default:
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Invalid state parameter'
            ));
            break;
    }
}else{
    echo json_encode(array(
        'status' => 'error',
        'message' => 'Missing state parameter'
    ));
}
?>