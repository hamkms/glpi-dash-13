<?php

global $CFG_GLPI;

global $DB;

require_once __DIR__ . '/inc/sanitize_settings.php';

Session::checkLoginUser();
Session::checkRight("profile", READ);

$userID = $_SESSION['glpiID'];

# entity in index
$sql_e = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'entity' AND users_id = ".$userID."";
$result_e = $DB->doQuery($sql_e);
$sel_ent = $DB->result($result_e,0,'value');

if($sel_ent == '') { 	
	//if($sel_ent == '') { 	
   //$sel_ent1 = explode(",",$sel_ent);
	$entities = $_SESSION['glpiactiveentities'];
	$sel_ent = implode(",",$entities);		
	$query = "SELECT name FROM glpi_entities WHERE id IN (".$sel_ent.")";
	$result = $DB->doQuery($query);
	$ent_name1 = $DB->result($result,0,'name');
	if(count($entities)>1) {
		$ent_name = __('Tickets Statistics','dashboard');
	} else {
		$ent_name = __('Tickets Statistics','dashboard')." :  ". $ent_name1 ;
	}		
}

elseif(strstr($sel_ent,",")) { 	
	$ent_name = __('Tickets Statistics','dashboard');
}

else {
	$query = "SELECT name FROM glpi_entities WHERE id IN (".$sel_ent.")";
	$result = $DB->doQuery($query);
	$ent_name1 = $DB->result($result,0,'name');
	$ent_name = __('Tickets Statistics','dashboard')." :  ". $ent_name1 ;
}

# years in index
$sql_y = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'num_years' AND users_id = ".$userID."";
$result_y = $DB->doQuery($sql_y);
$num_years = $DB->result($result_y,0,'value');

if($num_years == '') {
	$num_years = 0;
}

# color theme
$sql_theme = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'theme' AND users_id = ".$userID."";
$result_theme = $DB->doQuery($sql_theme);
$theme = $DB->result($result_theme,0,'value');
$style = $theme;

if($theme == '' || substr($theme,0,5) == 'skin-' ) {
	$theme = 'material.css';
	$style = 'material.css';
}

$theme = dashboard_allowed_theme($theme);
$style = dashboard_allowed_theme($style);

$_SESSION['theme'] = $theme;
$_SESSION['style'] = $theme;


# background
$sql_back = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'back' AND users_id = ".$userID."";
$result_back = $DB->doQuery($sql_back);
$back = $DB->result($result_back,0,'value');

if($back == '') {
	$back = 'bg1.jpg';	
}
$back = dashboard_allowed_background($back);
$_SESSION['back'] = $back;


# charts colors 
$sql_colors = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'charts_colors' AND users_id = ".$userID."";
$result_colors = $DB->doQuery($sql_colors);
$colors = $DB->result($result_colors,0,'value');

if($colors == '') {
	$colors = 'default.js';	
}

$colors = dashboard_allowed_chart_theme($colors);

$_SESSION['charts_colors'] = $colors;

    switch (date("m")) {
	    case "01": $mes = __('January','dashboard'); break;
	    case "02": $mes = __('February','dashboard'); break;
	    case "03": $mes = __('March','dashboard'); break;
	    case "04": $mes = __('April','dashboard'); break;
	    case "05": $mes = __('May','dashboard'); break;
	    case "06": $mes = __('June','dashboard'); break;
	    case "07": $mes = __('July','dashboard'); break;
	    case "08": $mes = __('August','dashboard'); break;
	    case "09": $mes = __('September','dashboard'); break;
	    case "10": $mes = __('October','dashboard'); break;
	    case "11": $mes = __('November','dashboard'); break;
	    case "12": $mes = __('December','dashboard'); break;
    }

   switch (date("w")) {
	    case "0": $dia = __('Sunday','dashboard'); break;    
	    case "1": $dia = __('Monday','dashboard'); break;
	    case "2": $dia = __('Tuesday','dashboard'); break;
	    case "3": $dia = __('Wednesday','dashboard'); break;
	    case "4": $dia = __('Thursday','dashboard'); break;
	    case "5": $dia = __('Friday','dashboard'); break;
	    case "6": $dia = __('Saturday','dashboard'); break;  
    }
    
//user image and name
	$sql_photo = "SELECT picture, name FROM glpi_users WHERE id = $userID ";	
	$res_photo = $DB->doQuery($sql_photo);
	$pic = $DB->result($res_photo,0,'picture');
	
	$photo_url = User::getURLForPicture($pic);      

//redirect tech profile
if(Session::haveRight("profile", READ)){		
	$redir = '';
}
else {		
	$redir = '<meta http-equiv="refresh" content="0; url=graphs/graf_tech.php?con=1" />'; 
}
		
//version check	              								              								
	$query_up = "SELECT value FROM glpi_plugin_dashboard_config WHERE name = 'update' AND users_id = $userID";
	$result_up = $DB->doQuery($query_up);

	$up_option = $DB->result($result_up,0,'value');	
	              
	if($up_option == 1) {  
	
		$plugin_info = plugin_version_dashboard();
					$urlv = "https://api.github.com/repos/hamkms/glpi-dash-13/releases/tags/".$plugin_info['version'];
		$headers = get_headers($urlv, 1);

		if(is_array($headers) && isset($headers[0]) && $headers[0] != '') {
			//if ($headers[0] == 'HTTP/1.1 200 OK') { }
					if (strpos($headers[0], '200') === false) {
						$newversion = "<a href='https://github.com/hamkms/glpi-dash-13/releases' target='_blank' rel='noopener noreferrer' style='margin-right: 12px; color:#fff;' class='blink_me'><i class='fa fa-refresh'></i><span>&nbsp;&nbsp;".  __('New version','dashboard'). " ". __( 'avaliable','dashboard'). " </span></a>";
			}
		}     
	}	
	      
?>

<!DOCTYPE html>
<html>
<head>
    <title>GLPI - Dashboard - Home</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	 <meta http-equiv="Pragma" content="public">
    <?php echo $redir; ?>        
    
    <link rel="icon" href="img/dash.ico" type="image/x-icon" />
	 <link rel="shortcut icon" href="img/dash.ico" type="image/x-icon" />    
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/material.min.css" rel="stylesheet">	  

    <!-- Styles -->   
    <!-- Color theme -->       		   
    <link rel="stylesheet" type="text/css" href="css/layout.css">
    
     <!-- this page specific styles -->
    <link rel="stylesheet" href="css/compiled/index.css" type="text/css" media="screen" />    

    <link href="css/styles.css" rel="stylesheet" type="text/css" />
    <link href="css/style-dash.css" rel="stylesheet" type="text/css" />
    <link href="css/dashboard.css" rel="stylesheet" type="text/css" />
    <link href="css/yamm.css" rel="stylesheet" type="text/css" />  
<script src="js/glpi12-bridge.js"></script>
 
	<script src="js/jquery.js"></script>
	<script src="js/menu.js"></script>
	<script src="js/material.min.js"></script>      		
	
<script type="text/javascript">
	function setIframeHeight(iframe) {
		if (!iframe) {
			return;
		}

		// DIAG-261226: temporary instrumentation for the infinite height growth
		// report. Remove once the cause is confirmed.
		var diag = {
			n: 0,
			last: [],
			log: []
		};
		window.__dashDiag = diag;
		var diagRender = function () {
			try {
				window.name = 'DIAG ' + JSON.stringify({ n: diag.n, comps: diag.components, muts: diagMutLog, last: diag.last.slice(-6), log: diag.log.slice(-12) });
			} catch (e) {}
		};
		var diagTopEl = function () {
			try {
				var d = iframe.contentDocument;
				if (!d || !d.body) {
					return '';
				}
				var maxBottom = 0;
				var label = '';
				var els = d.querySelectorAll('body *');
				for (var i = 0; i < els.length; i++) {
					var r = els[i].getBoundingClientRect();
					if (r.bottom > maxBottom) {
						maxBottom = r.bottom;
						label = els[i].id ? '#' + els[i].id : els[i].tagName + '.' + String(els[i].className).slice(0, 20);
					}
				}
				var n = els.length;
				var frames = d.querySelectorAll('iframe').length;
				var canvases = d.querySelectorAll('canvas').length;
				var hcharts = d.querySelectorAll('.highcharts-container').length;
				var scripts = d.querySelectorAll('script').length;
				var parts = [];
				parts.push('maxBottom=' + Math.round(maxBottom) + ' ' + label);
				parts.push('els=' + n + ' frames=' + frames + ' canvases=' + canvases + ' hc=' + hcharts + ' scripts=' + scripts);
				parts.push('odomMut=' + diagOdomMutCount);
				parts.push('odom=' + diagOdomState(d));
				parts.push('deep=' + diagDeepBottom(d));
				return parts.join(' | ');
			} catch (e) {
				return '';
			}
		};
		var diagOdomState = function (d) {
			try {
				var ids = ['odometer1', 'odometer2', 'odometer3', 'odometer4'];
				var parts = [];
				for (var i = 0; i < ids.length; i++) {
					var el = d.getElementById(ids[i]);
					if (!el) {
						parts.push(ids[i] + '=MISSING');
						continue;
					}
					var r = el.getBoundingClientRect();
					parts.push(ids[i] + '=' + Math.round(r.height) + 'h/' + Math.round(r.bottom) + 'b/' + el.className.replace(/\s+/g, '.').slice(0, 24));
				}
				return parts.join(' ');
			} catch (e) {
				return '';
			}
		};
		var diagDeepBottom = function (d) {
			try {
				var ids = ['content', 'container-fluid', 'pad-wrapper', 'charts', 'head', 'entidade2', 'graf_linhas', 'graf2', 'graf_tipo', 'graf4', 'graf_time', 'graf_time1', 'graf_source', 'graf_sat'];
				var parts = [];
				for (var i = 0; i < ids.length; i++) {
					var el = d.getElementById(ids[i]);
					if (!el) {
						parts.push(ids[i] + '=-');
						continue;
					}
					var r = el.getBoundingClientRect();
					parts.push(ids[i] + '=' + Math.round(r.height) + 'h@' + Math.round(r.bottom));
				}
				return parts.join(' ');
			} catch (e) {
				return '';
			}
		};
		var diagPush = function (entry) {
			diag.last.push(entry + ' | ' + diagTopEl());
			if (diag.last.length > 8) {
				diag.last.shift();
			}
			diag.log.push(entry);
			if (diag.log.length > 40) {
				diag.log.shift();
			}
			diagRender();
		};

		var contentObserver = null;
		var observedBody = null;
		var pendingFrame = null;
		var settleTimer = null;
		var measuring = false;
		var suppressMutations = false;
		var suppressTimer = null;
		var lastHeight = '';

		// Content height without the viewport floor: when the frame is taller than its
		// content, scrollHeight and the content boxes are stretched by min-height:100%,
		// so a collapsed re-measure is needed to recover the real (shorter) content.
		//
		// Phantom margin guard: themes with a negative top margin on the first section
		// (#charts in the material theme) collapse that margin through the un-padded
		// wrapper chain into the body, which stretches the body border-box above the
		// document origin. The region above the origin is not scrollable content, but
		// body.getBoundingClientRect().height includes it, so every measure read a
		// value above the current frame height and the fast path grew the frame by
		// the phantom plus its slack, forever. Count only the part of the body box
		// that starts at or below the document element top; the difference between
		// the two rect tops stays constant while the frame scrolls.
		// Real content height: the deepest bottom of any element inside the frame.
		// root/body scrollHeight and border-box height are floored by min-height:100%
		// on html/body and therefore equal the frame's own viewport height: once the
		// frame grew past the real content, every measure read the frame height back
		// as "content" and applied it, which grew the frame again — a self-feeding
		// loop that ran to Infinity (Chrome clamps the reads at INT_MAX). The deepest
		// element bottom is independent of the frame viewport, so it stays stable.
		var contentHeight = function (frameDocument) {
			var root = frameDocument.documentElement;
			var body = frameDocument.body;
			var deepest = 0;
			var label = '';
			var rootTop = 0;
			var rootSH = 0;
			var rootRectH = 0;
			var bodySH = 0;
			var bodyRectH = 0;
			var phantom = 0;
			var contentTop = 0;
			if (root && root.getBoundingClientRect) {
				rootTop = root.getBoundingClientRect().top;
				contentTop = rootTop;
			}
			if (body && body.querySelectorAll) {
				var els = body.querySelectorAll('*');
				for (var i = 0; i < els.length; i++) {
					var r = els[i].getBoundingClientRect();
					if (r.bottom > deepest) {
						deepest = r.bottom;
						label = els[i].id ? '#' + els[i].id : els[i].tagName + '.' + String(els[i].className).slice(0, 20);
					}
				}
			}
			if (root) {
				rootSH = root.scrollHeight;
				if (root.getBoundingClientRect) {
					rootRectH = Math.ceil(root.getBoundingClientRect().height);
				}
			}
			if (body) {
				bodySH = body.scrollHeight;
				if (body.getBoundingClientRect) {
					var bodyRect = body.getBoundingClientRect();
					phantom = rootTop - bodyRect.top;
					bodyRectH = Math.ceil(bodyRect.height - (phantom > 0 ? phantom : 0));
				}
			}
			var height = Math.max(Math.ceil(deepest - contentTop), 0);
			diag.components = 'content=' + height + ' deepest=' + label + ' rootSH=' + rootSH + ' rootRect=' + rootRectH + ' bodySH=' + bodySH + ' bodyRect=' + bodyRectH + ' phantom=' + phantom;
			return height;
		};

		var applyHeight = function (height) {
			var target = Math.max(Math.ceil(height + 12), 600) + 'px';
			if (target !== iframe.style.height) {
				lastHeight = target;
				iframe.style.height = target;
			}
		};

		var measure = function () {
			if (measuring) {
				return;
			}
			diag.n++;
			try {
				var frameDocument = iframe.contentDocument;
				if (!frameDocument || !frameDocument.documentElement) {
					return;
				}

				// Collapse, measure and restore within one task. With min-height:100%
				// on html/body the frame viewport floors scrollHeight, so a tall frame
				// would report the stale viewport and creep upward on every re-measure.
				// Doing all three steps before paint keeps the frame from bouncing and
				// recovers the true content height, shorter or taller than before.
				//
				// Resize feedback loop guard: changing the frame height fires a resize
				// event inside the frame, which makes ECharts re-render (canvas
				// mutations) and DataTables re-layout. Without this guard each such
				// mutation batch would re-trigger measure(), and because the collapsed
				// re-measure can read a slightly larger height each time, the frame
				// would creep upward forever. Only apply a height that actually
				// differs from the current one, and suppress the mutation batches the
				// change itself generates.
				var current = parseInt(iframe.style.height, 10);
				diagDiffOdom('pre-measure cur=' + current);

				// Fast path: min-height:100% on html/body floors the measurement at
				// the frame viewport, so a height above the current frame height can
				// only mean the content genuinely grew. Apply it directly instead of
				// collapsing the frame first: the collapse rewrites the frame height
				// twice within one task, which clamps the page scroll and makes the
				// charts jump while the user hovers them (chart tooltips rewrite the
				// style attribute continuously and feed the mutation observer).
				var grown = contentHeight(frameDocument);
				if (!isNaN(current) && grown > current + 24) {
					diagPush('fast cur=' + current + ' grown=' + grown + ' | ' + diag.components);
					measuring = true;
					suppressMutations = true;
					if (suppressTimer !== null) {
						window.clearTimeout(suppressTimer);
					}
					applyHeight(grown);
					suppressTimer = window.setTimeout(function () {
						suppressTimer = null;
						suppressMutations = false;
					}, 400);
					measuring = false;
					return;
				}

				measuring = true;
				suppressMutations = true;
				if (suppressTimer !== null) {
					window.clearTimeout(suppressTimer);
				}
				iframe.style.height = '600px';
				var height = contentHeight(frameDocument);
				diagDiffOdom('post-collapse');
				diagPush('slow cur=' + current + ' grown=' + height + ' | ' + diag.components);
				applyHeight(height);
				suppressTimer = window.setTimeout(function () {
					suppressTimer = null;
					suppressMutations = false;
				}, 400);
			} catch (error) {
				// Ignore cross-origin frames.
			} finally {
				measuring = false;
			}
		};

		// Coalesce mutation bursts into a single frame so rapid DOM changes cannot
		// bounce the frame height, which would re-trigger chart resize loops.
		var scheduleMeasure = function () {
			if (pendingFrame !== null) {
				return;
			}
			pendingFrame = window.requestAnimationFrame(function () {
				pendingFrame = null;
				measure();
			});
		};

		// Charts and DataTables keep rendering for a few hundred milliseconds after the
		// section markup is injected, so a single measurement can lag behind the final
		// content height and briefly clip the table controls. Re-measure on a short
		// debounce after the last mutation, then confirm once more after the render
		// settles.
		var scheduleSettle = function () {
			if (settleTimer !== null) {
				window.clearTimeout(settleTimer);
			}
			settleTimer = window.setTimeout(function () {
				settleTimer = null;
				measure();
				settleTimer = window.setTimeout(function () {
					settleTimer = null;
					measure();
				}, 350);
			}, 120);
		};

		// Chart internals (ECharts/Highcharts tooltips, canvases) rewrite style
		// attributes continuously while the user hovers a chart. Those mutations
		// carry no layout change and must not re-measure the frame: every measure
		// collapses and restores the frame height, which clamps the page scroll and
		// makes the whole page jump while hovering.
		var isChartMutation = function (target) {
			if (!target || target.nodeType !== 1 || typeof target.closest !== 'function') {
				return false;
			}
			return !!(target.closest('[data-dashboard-chart], .highcharts-container'));
		};

		var diagMutLog = [];
		var diagOdomSnap = null;
		var diagOdomMutCount = 0;
		var diagDescribe = function (el) {
			if (!el || !el.tagName) {
				return '?';
			}
			var id = el.id ? '#' + el.id : '';
			var cls = String(el.className || '').slice(0, 30);
			return el.tagName + id + '.' + cls;
		};
		var diagSnapshotOdom = function () {
			try {
				var d = iframe.contentDocument;
				if (!d) {
					return null;
				}
				var snap = {};
				var ids = ['odometer1', 'odometer2', 'odometer3', 'odometer4'];
				for (var i = 0; i < ids.length; i++) {
					var el = d.getElementById(ids[i]);
					if (el) {
						var r = el.getBoundingClientRect();
						snap[ids[i]] = Math.round(r.height) + '/' + Math.round(r.width) + '/' + el.textContent.replace(/\s+/g, '').slice(0, 12) + '/' + String(el.className).replace(/\s+/g, '.');
					} else {
						snap[ids[i]] = 'MISSING';
					}
				}
				return snap;
			} catch (e) {
				return null;
			}
		};
		var diagDiffOdom = function (tag) {
			var now = diagSnapshotOdom();
			if (!now) {
				return;
			}
			var parts = [];
			for (var k in now) {
				if (Object.prototype.hasOwnProperty.call(now, k) && diagOdomSnap && diagOdomSnap[k] !== now[k]) {
					parts.push(k + ': ' + diagOdomSnap[k] + ' -> ' + now[k]);
				}
			}
			if (parts.length && diagMutLog.length < 60) {
				diagMutLog.push('odom@' + tag + ': ' + parts.join('; '));
			}
			diagOdomSnap = now;
		};
		var handleMutations = function (mutations) {
			if (suppressMutations) {
				return;
			}
			for (var i = 0; i < mutations.length; i++) {
				var m = mutations[i];
				if (!isChartMutation(m.target)) {
					if (diagMutLog.length < 60) {
						diagMutLog.push(
							m.type + ' ' + diagDescribe(m.target) +
							(m.attributeName ? ' [' + m.attributeName + ']' : '') +
							(m.addedNodes && m.addedNodes.length ? ' +' + m.addedNodes.length : '') +
							(m.removedNodes && m.removedNodes.length ? ' -' + m.removedNodes.length : '')
						);
					}
					if (m.target && m.target.id && m.target.id.indexOf('odometer') === 0) {
						diagOdomMutCount++;
					}
					diagRender();
					scheduleMeasure();
					scheduleSettle();
					return;
				}
			}
		};

		// The observer must watch the live body of the current frame document. Attaching
		// it only from the load event misses documents that finished loading before
		// setIframeHeight ran (e.g. the Assets menu navigated the frame while the home
		// page was still loading): the section markup injected afterwards would never
		// re-measure the height and the table controls below it would stay clipped.
		// Re-attaching on every body change keeps coverage across navigations. Returns
		// true when a new body was attached, so callers can re-measure right away.
		var attachObserver = function () {
			var frameDocument = null;
			try {
				frameDocument = iframe.contentDocument;
			} catch (error) {
				return false;
			}
			if (!frameDocument || !frameDocument.body) {
				return false;
			}
			if (contentObserver && observedBody === frameDocument.body) {
				return false;
			}
			if (contentObserver) {
				contentObserver.disconnect();
			}
			contentObserver = new MutationObserver(handleMutations);
			contentObserver.observe(frameDocument.body, {
				childList: true,
				subtree: true,
				attributes: true,
				attributeFilter: ['style', 'class']
			});
			observedBody = frameDocument.body;
			return true;
		};

		iframe.addEventListener('load', function () {
			scheduleMeasure();
			attachObserver();
		});
		scheduleMeasure();
		attachObserver();

		// Safety net for a missed observer: after a navigation the frame body can be
		// replaced right after the observer attached, so mutation batches from the new
		// document would never arrive and the injected section would leave the frame
		// clipped. The periodic check re-attaches when the body changed and re-measures
		// only when the height actually drifted (24px tolerance), so a stable page
		// stays completely idle and a resize feedback loop cannot creep the frame.
		window.setInterval(function () {
			if (attachObserver()) {
				measure();
				return;
			}
			try {
				var frameDocument = iframe.contentDocument;
				if (!frameDocument || !frameDocument.documentElement) {
					return;
				}
				var current = parseInt(iframe.style.height, 10);
				if (isNaN(current)) {
					measure();
					return;
				}
				if (contentHeight(frameDocument) > current + 24) {
					measure();
				}
			} catch (error) {
				// Ignore cross-origin frames.
			}
		}, 1000);
	}

	$(window).on('load', function () {
		setIframeHeight(document.getElementById('iframe1'));
	});
		

	$(function($) {
		var options = {
		timeNotation: '24h',
		am_pm: true,
		fontSize: '14px'
	}
		$('#clock').jclock(options);
	});	
	
</script>    
   <!-- <link href="less/style.less" rel="stylesheet"  title="lessCss" id="lessCss"> -->

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
     <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
     <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
     <![endif]-->         
     <!-- <link href="fonts/fonts.css" rel="stylesheet" type="text/css" /> -->     
  	 <?php 
	  	echo '<link rel="stylesheet" type="text/css" href="./css/skin-'.$theme.'">'; 
	  echo '<link rel="stylesheet" type="text/css" href="./css/style-'.$style.'">';
    if (basename((string) $style) === 'default.css') {
        echo '<link rel="stylesheet" type="text/css" href="./css/style-default.css">';
    }
    echo '<link rel="stylesheet" type="text/css" href="./css/glpi12.css?v=20261224.2">';
 	 ?>  	  	 
</head>

	<?php
	if($theme == 'trans.css') {		
	   	echo "<body style=\"background: url('./img/".$back."') no-repeat top center fixed; \">";
   	}
	else {
   		echo "<body style='background-color: #e5e5e5;'>";
   	}	 
   ?>

<div class="site-holder dashboard-shell">
		<!-- top -->
<nav class="navbar navbar-default nav-delighted dashboard-toolbar-header" role="navigation" >
          <!-- Brand and toggle get grouped for better mobile display -->
           <div class="navbar-header" style="color:#fff;" >
               <a class="navbar-brand hidden-xs" href="<?php echo $CFG_GLPI['url_base'].'/front/ticket.php';?>" target="_blank" style="width: 290px; margin-left: -55px; margin-top:-2px;">
						 
                  <span style="font-size:18px;"><?php echo '<img src='. $photo_url .' alt="" title="Upload photo in user profile" class="avatar" style="height: 40px; margin-left: 0px; " />&nbsp;&nbsp;'; ?><?php echo $_SESSION["glpifirstname"];?></span>                  
                	</a>          	
           </div>
				<!-- NAVBAR LEFT  -->					
				<div id="navbar-left" class="nav navbar-nav pull-left hidden-xs" style="margin-top: 20px;"> 					    
		        <a href="index.php" style="margin-top:6px; margin-left: 30px;">           
		            <span class="name" style="color: #FFF; font-size:14pt;">
		                GLPI - <?php echo htmlescape($ent_name); ?>
		            </span>            
		        </a>					    
     </div>
				<!-- /NAVBAR LEFT -->					
			<ul class="nav navbar-nav pull-right hidden-xs dashboard-header-meta">
					<li id="header-user" style="color:#FFF; font-size:10pt; margin-top:8px; margin-right:15px;">										
						<span class="username">		
							<?php if(isset($newversion)) echo $newversion; ?>					
							<script type="text/javascript">
								var d_names = <?php echo '"'.$dia.'"' ; ?>;
								var m_names = <?php echo '"'.$mes.'"' ; ?>;									
								var d = new Date();
								var curr_day = d.getDay();
								var curr_date = d.getDate();
								var curr_month = d.getMonth();
								var curr_year = d.getFullYear();									
								document.write("<i class='fa fa-calendar' style='color:#fff;'> </i><span style='font-size:14px;'>  " + d_names + ", " + curr_date + " " + m_names + " " + curr_year +"</span>" );							
							</script> 
						</span><p>
						<span id="clock" style="float:right;"></span>																				
					</li>
			</ul>
			     <!-- /.navbar-collapse -->
           	<!-- Collect the nav links, forms, and other content for toggling -->
				<div class="collapse navbar-collapse">
               	<ul class="nav navbar-nav navbar-right">
                  	<li></li>
                    <li></li>
            </ul>
				</div>
            <!-- /.navbar-collapse -->                         
		</nav>
               
<!-- Demo navbar -->
    <div class="navbar yamm navbar-default nav-delighted" id="menuHeader"> 
    
        <div class="navbar-header" >
          <button id="btn-collapse" type="button" data-toggle="collapse" data-target="#navbar-collapse-1" class="navbar-toggle"><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button>
        </div>    
    
		<div id="navbar-collapse-1" class="navbar-collapse collapse">
		  <ul class="nav navbar-nav">
                   
          <!--<li class="nav-link"><span onclick="location.href=('index.php')"><a href="#" data-toggle="dropdown" class="dropdown-toggle nav-icon"><i class='fa fa-dashboard'></i>&nbsp;Dashboard</a></span></li>-->
          <li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1" onclick="location.href=('index.php')"><i class='fa fa-dashboard'></i>&nbsp; Dashboard</span></a></li>
		  <li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1" onclick="window.open('./graphs/graf_tech.php?con=1','iframe1');"><i class='fa fa-area-chart'></i>&nbsp; <?php echo __('My Dashboard','dashboard');?></span></a></li>

           <!-- Classic dropdown -->            
            <li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1"><i class='fa fa-edit'></i>&nbsp;<?php echo __('Tickets','dashboard');?>&nbsp;<b class="caret"></b></span></a>
              <ul role="menu" class="dropdown-menu">
                <li><a tabindex="-1" href="./tickets/tickets.php" target="_blank"> <?php echo __('Overall','dashboard'); ?> </a></li>
                <li><a tabindex="-1" href="./tickets/select_ent.php" target="_blank"> <?php echo __('by Entity','dashboard'); ?> </a></li>
                <li><a tabindex="-1" href="./tickets/select_grupo.php" target="_blank">  <?php echo __('by Group','dashboard'); ?> </a></li>                
                <!-- <li><a tabindex="-1" href="./map/index.php" target="_blank"> <?php echo __('Map','dashboard'); ?> </a></li> -->
                <li class="dropdown-submenu">
       			   <a tabindex="-1" href="#"><?php echo __('Map','dashboard'); ?></a>
	               <ul class="dropdown-menu">
	                  <li><a href="./map/index.php" target="_blank" > <?php echo __('by Entity','dashboard'); ?> </a></li>
	                  <li><a href="./map/map_loc.php" target="_blank" > <?php echo __('by Location','dashboard'); ?> </a></li>							   
	               </ul>
	            </li> 
              </ul>
            </li>            
 
            <!-- Classic list -->
			<li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1"><i class='fa fa-file-text'></i>&nbsp;<?php echo __('Reports','dashboard');?>&nbsp;<b class="caret"></b></span></a>
              <ul class="dropdown-menu multi-level" role="menu">
                
                  <!-- Content container to add padding -->
                  <div class="yamm-content" style="width:400px;">
                    <div class="row">
                      <ul class="col-sm-2 list-unstyled menu1" style="width:180px;">
                       <li>
                          <!-- <p><strong>Links Title</strong></p> -->
                        </li>
                         
                        <li><a href="./reports/rel_assets.php" target="iframe1" > <?php echo __('Assets'); ?> </a></li>                        
                        <li><a href="./reports/rel_categorias.php?con=1" target="iframe1" > <?php echo __('Category'); ?> </a></li>
                        <li><a href="./reports/rel_tickets.php" target="iframe1" > <?php echo _sn('Ticket','Tickets',2); ?> </a></li>                                                						                                                                                                                       
                        <li><a href="./reports/rel_entidades.php?con=1" target="iframe1" > <?php echo _sn('Entity','Entities',2); ?> </a></li>
                        <li><a href="./reports/rel_grupos.php?con=1" target="iframe1" > <?php echo _sn('Group','Groups',2); ?> </a></li>
                        <li><a href="./reports/rel_localidades.php?con=1" target="iframe1" > <?php echo _n('Location', 'Locations', 2); ?> </a></li>
                        <li><a href="./reports/rel_projects.php?con=1" target="iframe1" > <?php echo _sn('Project','Projects',2); ?> </a></li>                       
                        <li><a href="./reports/rel_satisfacao.php" target="iframe1" > <?php echo __('Satisfaction'); ?> </a></li>
                        <li><a href="./reports/rel_tecnicos.php?con=1" target="iframe1" > <?php echo _sn('Technician','Technicians',2,'dashboard'); ?> </a></li>
                       
								<li class="dropdown-submenu">
                				<a tabindex="-1" href="#"><?php echo __('Cost'); ?></a>
				               <ul class="dropdown-menu">
									<li><a href="./reports/rel_custo_ent.php" target="iframe1" style="color:#000;"> <?php echo __('by Entity','dashboard'); ?> </a></li>
									<li><a href="./reports/rel_custo_tec.php" target="iframe1" style="color:#000;"> <?php echo __('by Technician','dashboard'); ?> </a></li>
									<li><a href="./reports/rel_custo_req.php" target="iframe1" style="color:#000;"> <?php echo __('by Requester','dashboard'); ?> </a></li>   
									<li><a href="./reports/rel_custo_loc.php" target="iframe1" style="color:#000;"> <?php echo __('by Location','dashboard'); ?> </a></li>
				               </ul>
				             </li> 
								<li class="dropdown-submenu">
							   <a tabindex="-1" href="#"><?php echo __('Summary','dashboard'); ?></a>
				               <ul class="dropdown-menu">
									<li><a href="./reports/rel_sint_all.php" target="iframe1" style="color:#000;"> <?php echo __('Overall','dashboard'); ?> </a></li>
									<li><a href="./reports/rel_sint_ent.php" target="iframe1" style="color:#000;"> <?php echo __('by Entity','dashboard'); ?> </a></li>
									<li><a href="./reports/rel_sint_tec.php" target="iframe1" style="color:#000;"> <?php echo __('by Technician','dashboard'); ?> </a></li>
									<li><a href="./reports/rel_sint_req.php" target="iframe1" style="color:#000;"> <?php echo __('by Requester','dashboard'); ?> </a></li>   
				               </ul>
				             </li> 
                        
								<li class="dropdown-submenu">
		                		<a tabindex="-1" href="#"><?php echo __('SLA','dashboard'); ?> </a>
						         <ul class="dropdown-menu">
										<li><a href="./reports/rel_sltsas.php?con=1" target="iframe1" style="color:#000;"><?php echo __('Time to own'); ?></a></li>
										<li><a href="./reports/rel_sltsrs.php?con=1" target="iframe1" style="color:#000;"><?php echo __('Time to resolve'); ?></a></li>										
									</ul>
						      </li> 
								<li class="dropdown-submenu">
		                		<a tabindex="-1" href="#"><?php echo __('OLA'); ?> </a>
						         <ul class="dropdown-menu">
										<li><a href="./reports/rel_oltsas.php?con=1" target="iframe1" style="color:#000;"><?php echo __('Time to own'); ?></a></li>
										<li><a href="./reports/rel_oltsrs.php?con=1" target="iframe1" style="color:#000;"><?php echo __('Time to resolve'); ?></a></li>										
									</ul>
						      </li> 						      
						      			             				                                
								<li class="dropdown-submenu">
                			   <a tabindex="-1" href="#"><?php echo _sn('Task','Tasks',2); ?></a>
				               <ul class="dropdown-menu">
									<li><a href="./reports/rel_tarefa.php" target="iframe1" style="color:#000;"> <?php echo __('Technician'); ?> </a></li>
									<li><a href="./reports/rel_task_req.php" target="iframe1" style="color:#000;"> <?php echo  __('Requester'); ?> </a></li>   
									<li><a href="./reports/rel_tarefa_cham.php" target="iframe1" style="color:#000;"> <?php echo  __('Tickets','dashboard'); ?> </a></li>   
									<li><a href="./reports/rel_task_ent.php" target="iframe1" style="color:#000;"> <?php echo  __('Entity','dashboard'); ?> </a></li>   
				               </ul>
				             </li>				             
                      </ul>
                                           
                      <ul class="col-sm-2 list-unstyled menu1" style="width:180px;"> 
                        <li>
                          <!-- <p><strong>Links Title</strong></p> -->                        
                        <li><a href="./reports/rel_categoria.php" target="iframe1" > <?php echo __('by Category','dashboard'); ?> </a></li>                        
                        <li><a href="./reports/rel_data.php" target="iframe1" > <?php echo __('by Date','dashboard'); ?> </a></li> 
                        <li><a href="./reports/rel_entidade.php" target="iframe1" > <?php echo __('by Entity','dashboard'); ?> </a></li>
                        <li class="dropdown-submenu">
		                		<a tabindex="-1" href="#"><?php echo __('by Group','dashboard'); ?> </a>
						         <ul class="dropdown-menu">
										<li><a href="./reports/rel_grupo_tec.php" target="iframe1" style="color:#000;"><?php echo __('Assigned'); ?></a></li>										
										<li><a href="./reports/rel_grupo_req.php" target="iframe1" style="color:#000;"><?php echo __('Requester','dashboard'); ?></a></li>
									</ul>
						      </li> 
  								<li class="dropdown-submenu">
		                		<a tabindex="-1" href="#"><?php echo __('by OLA','dashboard'); ?> </a>
						         <ul class="dropdown-menu">
										<li><a href="./reports/rel_oltsa.php" target="iframe1" style="color:#000;"><?php echo __('Time to own'); ?></a></li>
										<li><a href="./reports/rel_oltsr.php" target="iframe1" style="color:#000;"><?php echo __('Time to resolve'); ?></a></li>										
									</ul>
						      </li>
                        <li><a href="./reports/rel_localidade.php" target="iframe1" > <?php echo __('by Location','dashboard'); ?> </a></li>
                        <li><a href="./reports/rel_usuario.php" target="iframe1" > <?php echo __('by Requester','dashboard'); ?> </a></li>
                        <li><a href="./reports/rel_tecnico.php" target="iframe1" > <?php echo __('by Technician','dashboard'); ?> </a></li>                
                        </li>

								<li class="dropdown-submenu">
		                		<a tabindex="-1" href="#"><?php echo __('by SLA','dashboard'); ?> </a>
						         <ul class="dropdown-menu">
										<li><a href="./reports/rel_sltsa.php" target="iframe1" style="color:#000;"><?php echo __('Time to own'); ?></a></li>
										<li><a href="./reports/rel_sltsr.php" target="iframe1" style="color:#000;"><?php echo __('Time to resolve'); ?></a></li>										
									</ul>
						      </li> 
  								<li class="dropdown-submenu">
		                		<a tabindex="-1" href="#"><?php echo __('by OLA','dashboard'); ?> </a>
						         <ul class="dropdown-menu">
										<li><a href="./reports/rel_oltsa.php" target="iframe1" style="color:#000;"><?php echo __('Time to own'); ?></a></li>
										<li><a href="./reports/rel_oltsr.php" target="iframe1" style="color:#000;"><?php echo __('Time to resolve'); ?></a></li>										
									</ul>
						      </li>
						       							
                      </ul>
            	</div>
      </div>      
              </ul>
            </li>            
            
            <li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1"><i class='fa fa-bar-chart-o'></i>&nbsp;<?php echo __('Charts','dashboard');?>&nbsp;<b class="caret"></b></span></a>
              <ul class="dropdown-menu">                
                  <!-- Content container to add padding -->
                  <div class="yamm-content" style="width:400px;">
                    <div class="row">
                      <ul class="col-sm-2 list-unstyled menu1" style="width:180px;">
                        <li><!-- <p><strong>Links Title</strong></p> --></li>
                        <li><a href="./graphs/ativos.php" target="iframe1" > <?php echo __('Assets'); ?> </a></li>
                        <li><a href="./graphs/categorias.php" target="iframe1" > <?php echo __('Category'); ?> </a></li>
                        <li><a href="./graphs/entidades.php" target="iframe1" > <?php echo _n('Entity', 'Entities', 2); ?> </a></li>
                        <li><a href="./graphs/grupos.php" target="iframe1" > <?php echo _sn('Group','Groups',2); ?> </a></li>
                        <li><a href="./graphs/local.php" target="iframe1" > <?php echo _n('Location', 'Locations', 2); ?> </a></li>
                        <li><a href="./graphs/usuarios.php" target="iframe1" > <?php echo __('Requester','dashboard'); ?> </a></li>
                        <li><a href="./graphs/satisfacao.php" target="iframe1" > <?php echo __('Satisfaction','dashboard'); ?> </a></li>
                        <li><a href="./graphs/tecnicos.php" target="iframe1" > <?php echo __('Technician','dashboard'); ?> </a></li>
                        <li><a href="./graphs/times.php" target="iframe1" > <?php echo __('Time range'); ?> </a></li>
                      </ul>

                      <ul class="col-sm-2 list-unstyled menu1" style="width:180px;">
                        <li><!-- <p><strong>Links Title</strong></p> --></li>                        
								<li><a href="./graphs/graf_categoria.php" target="iframe1" > <?php echo __('by Category','dashboard'); ?> </a></li>
                        <li><a href="./graphs/geral_mes.php" target="iframe1" > <?php echo __('by Date','dashboard'); ?> </a></li>
                        <li><a href="./graphs/graf_entidade.php" target="iframe1" > <?php echo __('by Entity','dashboard'); ?> </a></li>
								<li><a href="./graphs/graf_grupo.php" target="iframe1" > <?php echo __('by Group','dashboard'); ?> </a></li>
								<li><a href="./graphs/graf_localidade.php" target="iframe1" > <?php echo __('by Location','dashboard'); ?> </a></li>
                        <li><a href="./graphs/graf_usuario.php" target="iframe1" > <?php echo __('by Requester','dashboard'); ?> </a></li>
                        <li><a href="./graphs/graf_tecnico.php" target="iframe1" > <?php echo __('by Technician','dashboard'); ?> </a></li>
                        <li><a href="./graphs/graf_tipo.php" target="iframe1" > <?php echo __('by Type','dashboard'); ?> </a></li>

								<li class="dropdown-submenu">
		                		<a tabindex="-1" href="#"><?php echo __('SLA','dashboard'); ?> </a>
						         <ul class="dropdown-menu">
										<li><a href="./graphs/sltsa.php" target="iframe1" style="color:#000;"><?php echo __('Time to own'); ?></a></li>
										<li><a href="./graphs/sltsr.php" target="iframe1" style="color:#000;"><?php echo __('Time to resolve'); ?></a></li>										
									</ul>
						      </li> 	
						      
  								<li class="dropdown-submenu">
		                		<a tabindex="-1" href="#"><?php echo __('OLA'); ?> </a>
						         <ul class="dropdown-menu">
										<li><a href="./graphs/oltsa.php" target="iframe1" style="color:#000;"><?php echo __('Time to own'); ?></a></li>
										<li><a href="./graphs/oltsr.php" target="iframe1" style="color:#000;"><?php echo __('Time to resolve'); ?></a></li>										
									</ul>
						      </li> 							
				             
                      </ul>
                    </div>
                  </div>                
              </ul>
            </li>           
            
            <!-- Classic dropdown -->	            
			<!--<li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1" onclick="window.open('./metrics/index.php','self');"><i class='fa fa-line-chart'></i>&nbsp; <?php echo __('Metrics','dashboard');?></span></a>-->
			<li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1"><i class='fa fa-line-chart'></i>&nbsp;<?php echo __('Metrics','dashboard');?>&nbsp;<b class="caret"></b></span></a>
              <ul role="menu" class="dropdown-menu">
                <li><a tabindex="-1" href="./metrics/index.php" target="_blank"> <?php echo __('Overall','dashboard'); ?> </a></li>
                <li><a tabindex="-1" href="./metrics/select_ent.php" target="_blank"> <?php echo __('by Entity','dashboard'); ?> </a></li>
                <li><a tabindex="-1" href="./metrics/select_grupo.php" target="_blank">  <?php echo __('by Group','dashboard'); ?> </a></li>                
              </ul>			
			</li>			
						
			<li class="dropdown menu"><a href="#" data-toggle="dropdown" class="dropdown-toggle" style="color:#fff;"><span class="text-nav1" onclick="window.open('./assets/assets.php','iframe1');"><i class='fa fa-desktop'></i>&nbsp; <?php echo __('Assets');?></span></a></li>

            </ul>
          	</div>
      </div>      
        
		<iframe id="iframe1" name="iframe1" class="iframe" src="main.php"  width="100%" scrolling="no" style="overflow-x:hidden; overflow-y:hidden; border:0px solid white; overflow:hidden;"></iframe>
</div>

<script>
function openDashboardConfig() {
	var frame = document.getElementById('iframe1');
	if (frame) {
		frame.src = 'config.php';
		window.scrollTo({top: 0, behavior: 'smooth'});
	}
}
window.openDashboardConfig = openDashboardConfig;
</script>

	<!-- /.site-holder -->
 	<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
 	<!-- Include all compiled plugins (below), or include individual files as needed -->
	<script src="js/jquery-ui-1.10.2.custom.min.js"></script>
	<script src="js/bootstrap.min.js"></script>                    
	<script src="js/jquery.jclock.js"></script>

 	<!-- Remove below two lines in production
 	<script src="js/theme-options.js"></script>       
 	<script src="js/core.js"></script>  --> 
</body>
</html>
