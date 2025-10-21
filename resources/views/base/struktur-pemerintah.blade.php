
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
* {
	padding: 0px;
	margin: 0px;
	box-sizing: border-box;
}
body {
	height: 100vh;
	display: grid;
	align-items: center;
	font-family: 'Poppins', sans-serif;
}
.container{
  max-width: 100vw !important;
}

.tree {
	width: 100%;
	height: auto;
	text-align: center;
}
.tree ul {
	padding-top: 9px;
	position: relative; */
	transition: .5s;
}
.tree li {
	display: inline-table;
	text-align: center;
	list-style-type: none;
	position: relative;
	padding: 10px;
	transition: .5s;

}
.tree li::before, .tree li::after {
	content: '';
	position: absolute;
	top: 0;
	right: 50%;
	border-top: 1px solid #ccc;
	width: 51%;
	height: 10px;
}
.tree li::after {
	right: auto;
	left: 50%;
	border-left: 1px solid #ccc;
}
.tree li:only-child::after, .tree li:only-child::before {
	display: none;
}
.tree li:only-child {
	padding-top: 0;
}
.tree li:first-child::before, .tree li:last-child::after {
	border: 0 none;
}
.tree li:last-child::before {
	border-right: 1px solid #ccc;
	border-radius: 0 5px 0 0;
	-webkit-border-radius: 0 5px 0 0;
	-moz-border-radius: 0 5px 0 0;
}
.tree li:first-child::after {
	border-radius: 5px 0 0 0;
	-webkit-border-radius: 5px 0 0 0;
	-moz-border-radius: 5px 0 0 0;
}
.tree ul ul::before {
	content: '';
	position: absolute;
	top: 0;
	left: 50%;
	border-left: 1px solid #ccc;
	width: 0;
	height: 20px;
}
.tree li a {
	border: 1px solid #ccc;
	padding: 10px;
	display: inline-grid;
	border-radius: 5px;
	text-decoration-line: none;
	border-radius: 5px;
	transition: .5s;
	line-clamp: 5;
	overflow: hidden;
	max-width: 200px;
}
.tree li a img {
	width: 80px;
	height: 80px;
	margin-bottom: 10px !important;
	border-radius: 100px;
	margin: auto;
}
.tree li a span {
	border: 1px solid #ccc;
	border-radius: 5px;
	color: #666;
	padding: 10px;
	font-size: 12px;
	text-transform: uppercase;
	letter-spacing: 1px;
	font-weight: 500;
	
}
/*Hover-Section*/
.tree li a:hover, .tree li a:hover i, .tree li a:hover span, .tree li a:hover+ul li a {
	background: #c8e4f8;
	color: #000;
	border: 1px solid #94a0b4;
}
.tree li a:hover+ul li::after, .tree li a:hover+ul li::before, .tree li a:hover+ul::before, .tree li a:hover+ul ul::before {
	border-color: #94a0b4;
}

</style>


@extends('layouts.appFrontEnd')
@section('content')
<body>
		<div class="container">
            <div class="section-title-box text-center">
                <h2 class="section-title text-capitalize">Struktur Kelurahan</h2>
            </div>
			<div class="row">
				<div class="tree">
					<ul>
						<li> 
							<a href="javascript:"><img src="{{ asset($lurah['image']) }}" onerror="this.src='{{ asset('assets/image/nophoto.png') }}'"><span>{{ $lurah['name'] }}</span>{{$lurah['jabatan']}}</a>
						    <ul>
								<li>
									<ul>
										<li> <a href="javascript:"><img src="{{ asset($sekretaris['image']) }}" onerror="this.src='{{ asset('assets/image/nophoto.png') }}'"><span>{{ $sekretaris['name']}}</span>{{$sekretaris['jabatan']}}</a> </li>
										<li> <a href="javascript:"><img src="{{ asset($seksi_pemerintahan['image']) }}" onerror="this.src='{{ asset('assets/image/nophoto.png') }}'"><span>{{ $seksi_pemerintahan['name'] }}</span>{{$seksi_pemerintahan['jabatan']}}</a></li>
										<li> <a href="javascript:"><img src="{{ asset($seksi_ekonomi['image']) }}" onerror="this.src='{{ asset('assets/image/nophoto.png') }}'"><span>{{$seksi_ekonomi['name']}}</span>{{$seksi_ekonomi['jabatan']}}</a></li>
										<li> <a href="javascript:"><img src="{{ asset($seksi_agama['image']) }}" onerror="this.src='{{ asset('assets/image/nophoto.png') }}'"><span>{{$seksi_agama['name']}}</span>{{$seksi_agama['jabatan']}}</a></li>
										<li> <a href="javascript:"><img src="{{ asset($seksi_persuratan['image']) }}" onerror="this.src='{{ asset('assets/image/nophoto.png') }}'"><span>{{ $seksi_persuratan['name'] }}</span>{{$seksi_persuratan['jabatan']}}</a></li>
										<li> <a href="javascript:"><img src="{{ asset($seksi_peng_pemerintahan['image']) }}" onerror="this.src='{{ asset('assets/image/nophoto.png') }}'"><span>{{ $seksi_peng_pemerintahan['name'] }}</span>{{$seksi_peng_pemerintahan['jabatan']}}</a></li>
										<li> <a href="javascript:"><img src="{{ asset($seksi_masyarakat['image']) }}" onerror="this.src='{{ asset('assets/image/nophoto.png') }}'"><span>{{ $seksi_masyarakat['name'] }}</span>{{$seksi_masyarakat['jabatan']}}</a></li>
										<li> <a href="javascript:"><img src="{{ asset($pengelola_agama['image']) }}" onerror="this.src='{{ asset('assets/image/nophoto.png') }}'"><span>{{ $pengelola_agama['name'] }}</span>{{$pengelola_agama['jabatan']}}</a></li>
										<li> <a href="javascript:"><img src="{{ asset($pengelola_keuangan['image']) }}" onerror="this.src='{{ asset('assets/image/nophoto.png') }}'"><span>{{ $pengelola_keuangan['name'] }}</span>{{$pengelola_keuangan['jabatan']}}</a></li>
									</ul>
								</li>
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</div>
</body>

@endsection
	