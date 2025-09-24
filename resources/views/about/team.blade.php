<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Our Team</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('css/team.css') }}" rel="stylesheet" />
</head>
<body>

@include('components.navbar')
  <header style="text-align: center; padding: 2rem; background: linear-gradient(to right, #db11e2ff, #bc0de7ff); color: white;">
    
    <h1>Our Team</h1>
    <p>Meet the passionate minds driving our success.</p>
  </header>

 <section class="team-container">
  <!-- Card 1 -->
  <div class="team-card">
    <img src="https://i.pravatar.cc/120?img=2" alt="Alice - Project Manager">
    <h3>Alice</h3>
    <p class="role">Project Manager</p>
    <p class="bio">Alice ensures every project runs smoothly and meets deadlines with her amazing organizational skills.</p>
    <a href="/teammember/promag" class="contact-button">Contact</a>
  </div>

  <!-- Card 2 -->
  <div class="team-card">
    <img src="https://i.pravatar.cc/120?img=2" alt="Michael - Lead Developer">
    <h3>Michael</h3>
    <p class="role">Lead Developer</p>
    <p class="bio">Michael loves coding and problem-solving.</p>
    <a href="/teammember/leaddev" class="contact-button">Contact</a>
  </div>

  <!-- Card 3 -->
  <div class="team-card">
    <img src="https://i.pravatar.cc/120?img=3" alt="Sophia - UI/UX Designer">
    <h3>Sophia</h3>
    <p class="role">UI/UX Designer</p>
    <p class="bio">Sophia creates stunning user experiences and designs that make our products stand out.</p>
    <a href="/teammember/uiux" class="contact-button">Contact</a>
  </div>

  <!-- Card 4 -->
  <div class="team-card">
    <img src="https://i.pravatar.cc/120?img=4" alt="David - Marketing Head">
    <h3>David</h3>
    <p class="role">Marketing Head</p>
    <p class="bio">David crafts creative campaigns and strategies that connect our products with the world.</p>
    <a href="/teammember/marketing" class="contact-button">Contact</a>
  </div>
</section>

<style>
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(to right, #3b0ca3, #8e1c7b);
  margin: 0;
  padding: 0;
  color: #333;
}
.team-container {
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
  justify-content: center;
  padding: 2rem;
}

.team-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  width: 220px;
  padding: 1rem;
  text-align: center;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.team-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.team-card img {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 1rem;
}

.team-card h3 {
  margin: 0.5rem 0 0.25rem;
  font-size: 1.2rem;
  color: #333;
}

.team-card .role {
  font-size: 0.9rem;
  color: #777;
  margin-bottom: 0.5rem;
}

.team-card .bio {
  font-size: 0.85rem;
  color: #555;
  margin-bottom: 1rem;
}

.contact-button {
  display: inline-block;
  padding: 0.5rem 1rem;
  background: #4d225eff;
  color: #fff;
  border-radius: 6px;
  text-decoration: none;
  font-size: 0.85rem;
  transition: background 0.3s ease;
}

.contact-button:hover {
  background: #bd50d3ff;
}
</style>

  @include('components.footer')

</body>
</html>
