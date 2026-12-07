<?PHP 
    $CONST_tstPgh = "Test Paragraph:<BR>TEST test AVA Il ABC abc XYZ xyz";
    $imgCredit = "Original photo by Makayla Barclay (image of the Benevolent)<BR>Modified and interpreted by AI [step 4]";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mars [Pilot application]</title>
        <LINK rel="stylesheet" href="M1-T2.css">
        <SCRIPT src="M1-L2 tutorial/M1-T2.js"></SCRIPT>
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
                        <TD><BUTTON onclick="window.location.href='M1-A2_Home.php'">Home</BUTTON></TD>
                        <TD><BUTTON DISABLED="true" onclick="window.location.href='M1-A1_Application.php'">Apply Now<BUTTON></TD>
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
                <H2>Starship Launch Schedule</H2>
            </HEADER>
            <P id="credit" class="smlTxt"><?PHP echo $imgCredit ?></P>
        </DIV>

        <!--[Sector]: Main :[Sector]-->
        
        <MAIN>
            <H2>Application fillout page</H2>
            <DIV id="invalMsg"></DIV>
            <P>This application is for a Mars Civilian Transporter Associate (MCTA) licence</P>

            <!-- [Sector]: form -->
             
            <FORM name="mctaForm" method="post" action="mctaApplicationProcess.php" onsubmit="return validateForm();">
                <DIV>
                    <LABEL for="inputName">Name: <P class="required">*</P></LABEL>
                    <INPUT type="text" id="inName" name="inputName" required>
                </DIV>
                <DIV>
                    <BUTTON type="submit">Submit</BUTTON>
                </DIV>
            </FORM>
        </MAIN>
    </body>
    <SCRIPT src="getInput.js"></SCRIPT>
    <SCRIPT SRC="slideshow.js"></SCRIPT>
    <SCRIPT SRC="toggleTheme.js"></SCRIPT>
    <SCRIPT>
        minecraftImgDisplay(indexMcImg);
    </SCRIPT>
</html>