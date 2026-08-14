<?php

function renderView(string $file,array $datas){
extract($datas);
require_once(PATHBASE."/app/views/$file");

}