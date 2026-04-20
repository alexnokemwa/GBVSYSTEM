<?php

/**
 * pagination class for pagination
 */

namespace app\models;

defined('ROOTPATH') or exit('Access Denied!');

class Pager
{
	public $links 			= array();
	public $offset 			= 0;
	public $page_number 	= 1;
	public $start 			= 1;
	public $end 			= 1;
	public $limit 			= 10;
	public $nav_class 		= "";
	public $nav_styles 		= "";
	public $ul_class 		= "pagination justify-content-center";
	public $ul_styles 		= "";
	public $li_class 		= "page-item";
	public $li_styles 		= "";
	public $a_class 		= "page-link";
	public $a_styles 		= "";

	public function __construct($limit = 10, $extras = 1)
	{
		// code...
  		$page_number = isset($_GET['page']) ? (int)$_GET['page']: 1;
 		$page_number = $page_number < 1 ? 1:$page_number;

 		$this->end = $page_number + $extras;
 		$this->start = $page_number - $extras;
 		if($this->start < 1)
 		{
 			$this->start = 1;
 		}

 		$this->offset = ($page_number - 1) * $limit;
 		$this->page_number = $page_number;
 		$this->limit = $limit;

		$query = $_GET;
		$query['page'] = $page_number;

		$path = $_SERVER['PHP_SELF'] ?? '';
		if (!empty($_SERVER['REQUEST_URI'])) {
			$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? $path;
		}

		$current_link = $path . '?' . http_build_query($query);

		$first_query = $query;
		$first_query['page'] = 1;
		$first_link = $path . '?' . http_build_query($first_query);

		$next_query = $query;
		$next_query['page'] = $page_number + $extras + 1;
		$next_link = $path . '?' . http_build_query($next_query);

 		$this->links['first'] = $first_link;
 		$this->links['current'] = $current_link;
 		$this->links['next'] = $next_link;
	}

	public function display($record_count = null)
	{
		if($record_count == null)
			$record_count = $this->limit;
		
		if($record_count == $this->limit || $this->page_number > 1){
		?>
		<br class="clearfix">
		<div>
			<nav class="<?=$this->nav_class?>" style="<?=$this->nav_styles?>">
			  <ul class="<?=$this->ul_class?>" style="<?=$this->ul_styles?>">
			    <li class="<?=$this->li_class?>" style="<?=$this->li_styles?>"><a class="<?=$this->a_class?>"  style="<?=$this->a_styles?>" href="<?=$this->links['first']?>">First</a></li>

			    <?php for($x = $this->start; $x <= $this->end;$x++):?>
 			    	<li style="<?=$this->li_styles?>" class="<?=$this->li_class?> 
 			    	<?=($x == $this->page_number)?' active ':'';?>
 			    	"><a style="<?=$this->a_styles?>" class="<?=$this->a_class?>" href="<?=
			    		str_replace('page=' . $this->page_number, 'page=' . $x, $this->links['current'])
			    		?>"><?=$x?></a></li>
 				<?php endfor;?>

			    <li class="<?=$this->li_class?>" style="<?=$this->li_styles?>"><a style="<?=$this->a_styles?>" class="<?=$this->a_class?>" href="<?=$this->links['next']?>">Next</a></li>
			  </ul>
			</nav>
	 	</div>
	 	<?php 
	 	}
	}
}
