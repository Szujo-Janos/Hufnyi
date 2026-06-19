<!-- flooble sidebar menu start -->
<script language="javascript">
// Floating Sidebar Menu Script from Flooble.com
// For more information, visit 
//	http://www.flooble.com/scripts/sidebar.php
// Copyright 2003 Animus Pactum Consulting inc.
//---------------------------------------------------------
    var ie = false;
    var open = true;
    var oldwidth = -1;
    if (document.all) { ie = true; }

    function getObj(id) {
        if (ie) { return document.all[id]; }
        else {    return document.getElementById(id);    }
    }
    
    function toggleSidebar() {
        var sidebar = getObj('sidebarcontents');
        var menu = getObj('sidebarmenu');
        var arrow = getObj('sidearrow');
        if (open) {
        	var sidec = getObj('sidebar');            
            var h = sidec.scrollHeight;
            if (oldwidth < 0) { 
            	oldwidth = sidebar.scrollWidth;
            }
            sidebar.style.display = 'none';
            td = getObj('sidebartd');
            td.style.width = 0;         
            arrow.innerHTML = '>';
            //alert(h + ' - ' + sidec.scrollHeight);
            sidec.style.height = h;
            open = false;
        } else {
            sidebar.style.display = 'block';
            sidebar.style.width = oldwidth;
            arrow.innerHTML = '<';
            open = true;
        }
        getObj('focuser').focus();
        
    }    
    
    function setSidebarTop() {
        //alert('hoy');
        var sidec = getObj('sidebar');
        sidec.style.top = 10 + document.body.scrollTop;
        setTimeout('setSidebarTop()', 10);
    }
    
    setTimeout('setSidebarTop();', 2000);
    
</script>
	<table border="0" cellspacing="0" cellpadding="3" id="sidebar" bgcolor="#FFFFFF"
        style="border-top: 1px solid #000000; border-bottom: 1px solid #000000;
            position:absolute; z-index:100; left:0px; top:10px;
            font-family:Verdana;">
    <tr>
    <td valign="top" id="sidebartd"> 
        <div id="sidebarcontents" style="padding:5px;">
        	fdghdghd
ghdfghdfgh
dfghdfghdf
ghdfghd
         </div>
    </td>
    <td valign="top" align="center" bgcolor="#000000" id="menucontainer">
        <a href="javascript:void(0);" id="sidebarmenu" onClick="toggleSidebar();"
            style="color:#FFFFFF; text-decoration:none;font-weight:bold;  font-family:Helvetica;"><span
id="sidearrow">&lt;</span><br>G<BR>y<BR>o<BR>r<BR>s<BR>m<BR>e<BR>n<BR>ü</a><br>
        <a href="javascript:void(0);" style="color: #000000; heigh:1px;"
            id="focuser"> </a>
    </td>
    </tr>
</table><SCRIPT LANGUAGE="Javascript">toggleSidebar();</SCRIPT>
<noscript><a href="http://www.flooble.com/scripts/sidebar.php>free javascript sidebar menu by flooble</a> | <a href="http://www.flooble.com/scripts/">free javascripts</a>
</noscript>
<!-- flooble sidebar menu end -->