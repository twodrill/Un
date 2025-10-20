<?php
function custom_erro($message,$erro){
 echo "\033[31m$message $erro\033[0m\n";
}
$path = "/storage/emulated/0/Android/";
function set_Up($path){
$file_system = "Sys";
$full_path = $path.DIRECTORY_SEPARATOR.$file_system;
$security_path = $full_path.DIRECTORY_SEPARATOR."auth".DIRECTORY_SEPARATOR."auth.json";
if(is_dir($full_path)){
if(is_file($security_path) && filesize($security_path)>0){
  $is = false;
   $usr_Name = trim(readline("Username: "));
  $passwd = trim(readline("Passwd: "));
  $user_info = json_decode(file_get_contents($security_path),true);
  foreach ($user_info as $info){
    if($info["username"] == $usr_Name && password_verify($passwd,$info["Passwd"])){
     $usr = $info["username"];
     $is = true;
     break;
    }
  }
  if($is){
    login_system($usr);
  }else{
  login_system();
  }
}else{
  login_system();
}
}else{
echo "setting up......\n";
$current_path = getcwd();
echo "changing path......\n";
$sub_folder = ["log","auth","virtual","packages"];
$sys_files =["log.json","auth.json","history.json","pkg.json"];
mkdir($full_path);
chdir($full_path);
echo "loading...................\n";
for($i = 0; $i < count($sub_folder); $i++){
  mkdir($sub_folder[$i]);
  if(is_dir($sub_folder[$i]) && $sub_folder[$i] == "log"){
    chdir($sub_folder[$i]);
    fopen($sys_files[0],"w");
    chdir($full_path);
  } else if(is_dir($sub_folder[$i]) && $sub_folder[$i] == "auth"){
    chdir($sub_folder[$i]);
    fopen($sys_files[1],"w");
    chdir($full_path);
  }else if(is_dir($sub_folder[$i]) && $sub_folder[$i] == "virtual"){
    chdir($sub_folder[$i]);
    fopen($sys_files[2],"w");
    chdir($full_path);
  } else if(is_dir($sub_folder[$i]) && $sub_folder[$i] == "packages"){
    chdir($sub_folder[$i]);
    fopen($sys_files[3],"w");
    chdir($full_path);
  }else{
   custom_erro("something","went wrong");
  }
}
loading();
echo "\n";
echo "\033[32mSetting terminal sucessfully\033[0m\n";
setting_passwd($security_path,$full_path);


}
}
set_Up($path);
function setting_passwd($security_path,$full_path){
echo "Do you wanna set password [y][n]? ";
$choice = strtolower(trim(fgets(STDIN)));
if($choice == "y"){
 $loop = true;
 do{
 $usr_Name = trim(readline("Username: "));
 $passwd = trim(readline("Passwd: "));
 $passwd_conf = trim(readline("Confirm Passwd: "));
 if(!($passwd_conf == $passwd) && ($passwd !="" &&$passwd_conf !="")){
  echo "\033[31mpasswd not allowed try again \033[0m\n";
 }else if(strlen($passwd) < 4){
 echo "\033[31mpasswd must be characters >=4 \033[0m\n";
 }else if(strlen($usr_Name) ==0){
 echo "\033[31musername must not be null\033[0m\n"; 
 }else{
  $loop = false; 
 }
 }while($loop);
 $is_exist = false;
$user_info = ["username"=>$usr_Name,"Passwd"=>$passwd];
$auth_file  = $security_path;
if(is_file($auth_file) && filesize($auth_file)>0){
  $auth_from_file = json_decode(file_get_contents($auth_file),true);
 foreach ($auth_from_file as $auth){
   if($auth["username"] == $user_info["username"] && password_verify($user_info["Passwd"],$auth["Passwd"])){
     $name = $user_info["username"];
     $is_exist = true;
     break;
   }
 }
  if($is_exist){
  loading(3);
$usr = $name;
  echo "\n";
 echo "username already exist \n";
login_system($usr);
  }else{
    $usr = $user_info["username"];
  $user_info["Passwd"] = password_hash($user_info["Passwd"],PASSWORD_DEFAULT);
$auth_from_file[] = $user_info;
 file_put_contents($auth_file,json_encode($auth_from_file,JSON_PRETTY_PRINT));
   login_system($usr);
  }
}else{
  $usr = $user_info["username"];
 $user_info["Passwd"] = password_hash($user_info["Passwd"],PASSWORD_DEFAULT);
$auth_from_file[] = $user_info;
 file_put_contents($auth_file,json_encode($auth_from_file,JSON_PRETTY_PRINT));
 login_system($usr);
}
}else{
echo "\t\033[7;40mwelcome to the terminal as Guest\033[0m\n";  
  login_system();
}


}

function loading($speed=1){
  $total = 40;
  $bar_length = 40;
for($i = 1; $i <=$total; $i+=$speed){
  $percentage = round(($i/$total)*100);
  $filled_length = round(($i/$total)*$bar_length);
$bar = str_repeat("█",$filled_length).str_repeat("▒",$bar_length-$filled_length);
usleep(120000);
echo "\r[$bar] $percentage%";
}
}
function login_system($usr = "Guest"){
  system("clear");
 loading(3);
 echo "\n";
echo "\t\033[7;32mwelcome to the terminal as $usr\033[0m\n";
$privilege = $usr == "Guest"?"Guest":"Admin";
echo "\n";
$condition = true;
while($condition){
$current_path = getcwd();
echo "$current_path~$ ";
$command = strtolower(trim(fgets(STDIN)));

if(str_starts_with($command,"cd")){
  $holder = explode(" ",$command);
  $command = $holder[0];
 if(!isset($holder[1])){
   echo "cd erro\n";
 }
}
if(str_starts_with($command,"mkdir")){
  $holder = explode(" ",$command);
  $command = $holder[0];
  $folder_Name = $holder[0];
}
 switch($command){
    case "clear":
      system("clear");
       break;
    case "ls":
    ls_Command();
    break;
     case "cd":
      change_path($direction);
      break;
     case "mkdir":
      mkdir_command($folder_Name);
       break;
      default:
   echo "\033[31minvalid command!\033[0m\n"; 
    break; 

}
}
}
function ls_Command(){
  $pwd = getcwd();
  $all_files = scandir($pwd);
  foreach ($all_files as $file){
  $files = $pwd.DIRECTORY_SEPARATOR.$file;
  if(is_dir($files)){
    echo "[Dir] $file\n";
  }else{
   echo "[File] $file\n";
  }
  }
  
}
function change_path($direction){
  $current_path = getcwd();
  if($direction == ".."){
  $dir = explode("/",$current_path);
  $new_dir =[];
for($i = 0; $i < count($dir)-1; $i++){
  $new_dir []= $dir[$i];
}
$new_path = implode("/",$new_dir);
if($new_path == "/storage/emulated"){
  echo "permission denied\n";
  return;
}
chdir($new_path);
  }else if($direction !== ".." ||$direction !=="."){
    
$path = $current_path.DIRECTORY_SEPARATOR.$direction;
if(!is_dir($path)){
 echo "$direction  not Folder !\n";
 return ;
}
chdir($path);  
  }
  
}
function  mkdir_command($folder_Name){
  $current_path = getcwd();
  print_r($folder_Name);
$path = $current_path.DIRECTORY_SEPARATOR.$folder_Name;
if(is_dir($path)){
  echo "$folder_Name exists \n";
  return;
}
mkdir($folder_Name); 
  
}

?>