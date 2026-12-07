<?PHP
    //[SECTOR]: Global Variables

    $imgCredit = "Original photo by Makayla Barclay (image of the Benevolent)<BR>Modified and interpreted by AI [step 4]";
    
    $dateOfDeparture = "2026-12-20 16:10";
    $dOD_sec = strtotime($dateOfDeparture);
    $time = time();
    $secCntdwn = $dOD_sec - $time;

    //Constants
    $CONST_tstPgh = "Test Paragraph:<BR>TEST test AVA Il ABC abc XYZ xyz";
    $CONST_mins = 60;
    $CONST_hrs = 600;
    $CONST_days = 86400;

    //Math
    $days = floor($secCntdwn / $CONST_days);
    $hrs = floor(($secCntdwn % $CONST_days) / $CONST_hrs);
    $mins = floor(($secCntdwn % $CONST_mins) / $CONST_mins);

    //SECTOR: Control

    /*[DEBUG]*
    for ($idx01 = 0; $idx01 < 10; $idx01++) {
        echo "$idx01\r";
        flush();
        sleep(.1);
        //sleep(1);
    }

    for ($i = 1; $i <= 3; $i++) {
        echo "\rProgress: $i/3";
        usleep(300000);
    }/**/
    
    echo PHP_EOL;
    $msg ="";
    if($secCntdwn < 0 ){
        $msg = "NX2-04 Shuttle: Departed";
    }elseif($days > 30) {
        $msg = "---[No Scheduled departure]---";
    }elseif($days > 14) {
        $msg = "---[".$days." days until expected departure]---";
    }elseif($days > 3) {
        $msg = "T - ".$days." days remaining";
    }else{
        $msg = "T - ".$days." Day(s) ".$hrs.":".$min;
    }
    
    //SECTOR: functions
    function departureStat(){

        // SECTOR:  local variables
    }
?>
<!DOCTYPE html>
<HTML lang="en">
    <HEAD>
        <META charset="UTF-8">
        <META name="viewport" content="width=device-width, initial-scale=1.0">
        <TITLE>Starship Launch Schedule</TITLE>
        <LINK rel="icon" href="./images/icon/UAT Logo.png">
        <LINK rel="stylesheet" href="paralax.css">
        <LINK rel="stylesheet" href="theme.css">
        <LINK rel="stylesheet" href="toggleTheme.css">
        <LINK rel="stylesheet" href="font.css">
    </HEAD>
    <BODY>

        <!--[SECTOR]: Navigational plane :[SECTOR]-->

        <NAV>
            <DIV>
                <TABLE>
                    <TR>
                        <DIV class="navHeader" id="minecraftNav">
                            <IMG id="logo" src="./images/Logos/Tech Logo [V2][contrasted text][bg=null][Inline].png">
                        </DIV>
                        <TD><BUTTON onclick="window.location.href='M1-A1_Home.php'">Home</BUTTON></TD>
                        <TD><BUTTON onclick="window.location.href='M1-A1_Application.php'">Apply Now<BUTTON></TD>
                        <TD><BUTTON DISABLED="true" onclick="window.location.href='M2-A1.php'">Launch Schd.</BUTTON></TD>
                        <TD><BUTTON onclick="">Star Pod Dealership</BUTTON></TD>
                        <TD><BUTTON id="themeBtn">Toggle Theme</BUTTON></TD>
                    </TR>
                </TABLE>
            </DIV>
        </NAV>

        <!--[SECTOR]: Header :[SECTOR]-->

        <DIV class="headerImg" id="legoSpaceHeader">
            <HEADER>
                <H2>Starship Launch Schedule</H2>
            </HEADER>
            <P id="credit" class="smlTxt"><?PHP echo $imgCredit ?></P>
        </DIV>

        <!--[SECTOR]: Article :[SECTOR]-->

        <ARTICLE>
            <H3>Schedule</H3>
            <P><?php echo $msg ?></P>
            <P><?PHP echo $dateOfDeparture ?></P>
            <P>Next scheduled departure: <?PHP echo date("m-d-Y \» g:i:s A", $dOD_sec) ?></P>
        </ARTICLE>

        <!--[SECTOR]: Footer :[SECTOR]-->
         
        <FOOTER>
            <TABLE>
                <TR>
                    <TD>Extrernal Links</TD>
                    <TD></TD>
                    <TD></TD>
                    <TD></TD>
                </TR>
                <TR>
                    <TD><A class="headerLinks" id="uat" HREF="https://www.uat.edu/" onclick="confirmOpen(event, this.href)">UAT</A></TD>
                    <TD></TD>
                    <TD></TD>
                    <TD></TD>
                </TR>
                <TR>
                    <TD></TD>
                    <TD></TD>
                    <TD></TD>
                    <TD></TD>
                </TR>
                <TR>
                    <TD></TD>
                    <TD></TD>
                    <TD></TD>
                    <TD></TD>
                </TR>
                
            </TABLE>
        </FOOTER>
    </BODY>
    <!-- TODO: <SCRIPT src="getInput.js"></SCRIPT> -->
    <SCRIPT SRC="toggleTheme.js"></SCRIPT>
    <SCRIPT>
        setTimeout(()=>{
            location.reload();
        }, 10000);
    </SCRIPT>
</HTML>