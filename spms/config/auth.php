<?php
if(session_status()==PHP_SESSION_NONE) session_start();
function spms_parent(){ return $_SESSION['spms_parent']??null; }
function spms_admin(){  return $_SESSION['spms_admin']??null; }
function require_parent(){
    if(!isset($_SESSION['spms_parent'])){ header("Location: ../login.php"); exit(); }
}
function require_admin(){
    if(!isset($_SESSION['spms_admin'])){ header("Location: ../admin/login.php"); exit(); }
}
function h($s){ return htmlspecialchars((string)($s??''),ENT_QUOTES); }
function time_ago($dt){
    $diff=time()-strtotime($dt);
    if($diff<60)   return $diff.'s ago';
    if($diff<3600) return floor($diff/60).'m ago';
    if($diff<86400)return floor($diff/3600).'h ago';
    return date('d M Y',strtotime($dt));
}
?>
