<!DOCTYPE html>
<html>
	<head>
		<title>Wait</title>
		<style>
		body{
			background-color:rgb(204, 250, 36);
		}
		#loader:before{
			content:"";
			position:absolute;
			top:30%;
			left:40%;
			background-color:transparent;
			width:250px;
			height:250px;
			border-radius:50%;
			border:20px solid white;
			border-top-color:green;
			animation:spinner 1s linear infinite;
		}
		@keyframes spinner{
			to{
				transform:rotate(360deg)
			}
		}
        .sano {
            display: flex;
            justify-content: center;
            align-items: center;
            color: rgb(55, 178, 209);
            font-size: 50px;
            }
		</style>
	</head>
<body>    
	<div id="loader" class="sano">Kwishyura biri gukorwa...
	</div>
</body>
</html>
    