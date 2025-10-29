<style>
#tw-megamenu {
  display: grid;
  grid-template-columns: repeat(5, 1fr); /* thoda fixed 5 columns */
  gap: 30px;
  padding: 40px 50px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  align-items: start;
}

/* Digital Marketing section ko do columns jitni width de di */
#digital-marketing {
  grid-column: span 2;
  columns: 2;
  column-gap: 40px;
}

#tw-megamenu ul {
  list-style: none;
  padding: 0;
}

#tw-megamenu h3 {
  font-size: 22px;
  font-weight: 700;
  color: #550096;
  margin-bottom: 10px;
  position: relative;
  transition: all 0.3s ease;
}

#tw-megamenu h3::after {
  content: "";
  position: absolute;
  bottom: -8px;
  left: 0;
  width: 35px;
  height: 3px;
  background: #e80186;
  border-radius: 3px;
  transition: width 0.3s ease;
}

#tw-megamenu h3:hover::after {
   width: 70%;
}

#tw-megamenu a {
  text-decoration: none;
  color: #333;
  font-size: 15px;
  font-weight: 500;
  display: block;
  padding: 5px 0;
  transition: all 0.3s ease;
}

#tw-megamenu a:hover {
  color: #e80186;
  transform: translateX(5px);
}

#tw-megamenu .tw-megamenu-title h3:hover {
  color: #e80186;
   transform: translateX(0px);
}

.subTittle {
  font-weight: 700 !important;
  color: #550096;
  margin-top: 8px;
  display: block;
}


#tw-megamenu h3 {
  font-size: 24px; /* thoda bada heading */
  font-weight: 700;
  color: #550096;
  margin-bottom: 14px; /* spacing thoda zyada */
  position: relative;
  transition: all 0.3s ease;
}

#tw-megamenu a {
  font-size: 16px; /* slightly larger for readability */
  font-weight: 500;
  color: #333;
  display: block;
  padding: 6px 0;
  transition: all 0.3s ease;
}

.subTittle {
  font-weight: 700 !important;
  font-size: 16px; /* match regular links but bold */
  color: #550096;
  margin-top: 10px;
  display: block;
}

</style>

<div id="tw-megamenu" class="dropdown-menu tw-mega-menu show">
  
<style>
#digital-marketing {
  columns: 2; /* divide list into two vertical columns */
  column-gap: 40px;
}

#digital-marketing li {
  break-inside: avoid;
}

#digital-marketing .tw-megamenu-title,
#digital-marketing .tw-megamenu-title a {
  column-span: all;
  display: block;
}
</style>

<ul id="digital-marketing">
  <li class="tw-megamenu-title"><a href="#"><h3>Digital Marketing</h3></a></li>
  <li><a href="#">SEO Service</a></li>
  <li><a href="#">Local SEO</a></li>
  <li><a href="#">E-commerce SEO</a></li>

  <li><a href="#" class="subTittle">Ad Marketing / Management</a></li>
  <li><a href="#">Google Ads</a></li>
  <li><a href="#">Meta Ads</a></li>
  <li><a href="#">Remarketing Campaigns</a></li>

  <li><a href="#" class="subTittle">Social Media Marketing</a></li>
  <li><a href="#">Facebook Marketing</a></li>
  <li><a href="#">Instagram Marketing</a></li>
  <li><a href="#">LinkedIn Marketing</a></li>

  <li><a href="#" class="subTittle">Content Marketing</a></li>
  <li><a href="#">Blog Writing</a></li>
  <li><a href="#">Video Marketing</a></li>

  <li><a href="#" class="subTittle">Email Marketing</a></li>
  <li><a href="#">Newsletter Campaigns</a></li>
  <li><a href="#">Automated Drip Campaigns</a></li>

  <li><a href="#" class="subTittle">Influencer Marketing</a></li>
  <li><a href="#">Campaign Strategy</a></li>
  <li><a href="#">Influencer Collaboration</a></li>
</ul>

<div class="dev-section">
  <ul>
    <li class="tw-megamenu-title"><a href="#"><h3>Website Development</h3></a></li>
    <li><a href="#">Custom WordPress Website</a></li>
    <li><a href="#">Corporate Websites</a></li>
    <li><a href="#">E-commerce Websites (Shopify, WooCommerce)</a></li>
  </ul>

  <ul>
    <li class="tw-megamenu-title"><a href="#"><h3>Mobile App Development</h3></a></li>
    <li><a href="#">Android App Development</a></li>
    <li><a href="#">iOS App Development</a></li>
    <li><a href="#">Cross-Platform Apps (Flutter, React Native)</a></li>
  </ul>


</div>

<style>
.dev-section {
  display: flex;
  flex-direction: column;
  gap: 25px;
}
.dev-section ul {
  list-style: none;
  padding: 0;
}
</style>


<div class="design-section">
  <ul>
    <li class="tw-megamenu-title"><a href="#"><h3>UI / UX Design</h3></a></li>
    <li><a href="#">Mobile App Design</a></li>
    <li><a href="#">Web Design</a></li>
  </ul>

  <ul>
    <li class="tw-megamenu-title"><a href="#"><h3>Branding Service</h3></a></li>
    <li><a href="#">Graphics Designing</a></li>
    <li><a href="#">Rebranding</a></li>
    <li><a href="#">Logo Designing</a></li>
  </ul>
</div>

<style>
.design-section {
  display: flex;
  flex-direction: column; /* ek ke niche ek */
  gap: 25px; /* dono ke beech spacing */
}
.design-section ul {
  list-style: none;
  padding: 0;
}
</style>

<div class="design-section">
  <ul>
    <li class="tw-megamenu-title"><a href="#"><h3>Online Reputation Management</h3></a></li>
    <li><a href="#">Brand Reputation Management</a></li>
  </ul>

    <ul>
    <li class="tw-megamenu-title"><a href="#"><h3>Customize CRM</h3></a></li>
  </ul>
  </div>
</div>
