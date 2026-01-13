<?xml version="1.0" encoding="UTF-8"?>

<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform"> 

<xsl:template match="/">
<html>
<body>
    
    <style>

      body {
            font-family: 'Poppins', sans-serif;
            background: green;
            color: #fff;
            text-align: center;
        }

        header {
            padding: 20px;
            font-size: 28px;
            font-weight: bold;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
          
        }

        .container {
            margin-top: 20px;
        }

     
        table {
            background: pink;
            border-radius: 10px;
            border-collapse:collapse;
            overflow: hidden;
     
            transition: transform 0.3s ease;
            width: 80%;
            margin: auto;
        }

      

        th {
            background: rgba(0, 0, 0, 0.5);
            color: #fff;
            font-size: 18px;
            padding: 15px;
        }

        td {
            color: #fff;
            padding: 12px;
            transition: all 0.3s ease-in-out;
        }

    </style>

<center> 
<h2 > MY PRODUCT LIST </h2> 

<table border="1">


<tr bgcolor="pink">

<th>name</th>
<th>type</th>
<th>price</th>

</tr> 

<xsl:for-each select="product/makeup">

<tr>
<td><xsl:value-of select="name" /></td>
<td><xsl:value-of select="type" /></td>
<td><xsl:value-of select="price" /></td>
</tr>
</xsl:for-each>


 </table>   
 </center>
</body>
</html>



</xsl:template>
</xsl:stylesheet>
