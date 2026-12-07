<?PHP 
    $CONST_tstPgh = "Test Paragraph:<BR>TEST test AVA Il ABC abc XYZ xyz";
    $imgCredit = "Original photo by Makayla Barclay (image of the Benevolent)<BR>Modified and interpreted by AI [step 4]";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mars [home]</title>
        <LINK rel="icon" href="./images/icon/UAT Logo.png">
        <LINK rel="stylesheet" href="paralax.css">
        <LINK rel="stylesheet" href="theme.css">
        <LINK rel="stylesheet" href="toggleTheme.css">
        <LINK rel="stylesheet" href="font.css">
    </head>
    <body>
        <!--[Sector]: Navigational Plane :[Sector]-->
        
        <NAV>
            <DIV>
                <TABLE>
                    <TR>
                        <DIV class="navHeader" id="minecraftNav">
                            <IMG id="logo" src="./images/Logos/Tech Logo [V2][contrasted text][bg=null][Inline].png">
                        </DIV>
                        <TD><BUTTON DISABLED="true" onclick="window.location.href='M1-A2_Home.php'">Home</BUTTON></TD>
                        <TD><BUTTON onclick="window.location.href='M1-A1_Application.php'">Apply Now<BUTTON></TD>
                        <TD><BUTTON onclick="window.location.href='M2-A1.php'">Launch Schd.</BUTTON></TD>
                        <TD><BUTTON onclick="">Star Pod Dealership</BUTTON></TD>
                        <TD><BUTTON id="themeBtn">Toggle Theme</BUTTON></TD>
                    </TR>
                </TABLE>
            </DIV>
        </NAV>

        <!--[Sector]: Header :[Sector]-->

        <DIV class="headerImg" id="legoSpaceHeader">
            <HEADER>
                <H2>Mars Public Transport [Home]</H2>
            </HEADER>
            <P id="credit" class="smlTxt"><?PHP echo $imgCredit ?></P>
        </DIV>
        <MAIN>
            <H2>H2 goes here</H2>

        </MAIN>
    </body>
    <SCRIPT src="getInput.js"></SCRIPT>
    <SCRIPT SRC="slideshow.js"></SCRIPT>
    <SCRIPT SRC="toggleTheme.js"></SCRIPT>
    <SCRIPT>
        minecraftImgDisplay(indexMcImg);
    </SCRIPT>
</html>