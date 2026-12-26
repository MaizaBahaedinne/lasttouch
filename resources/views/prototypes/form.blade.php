<form>
<label>Nom<input id="name" autocomplete="name" required></label>
<label>Téléphone ou WhatsApp<input id="phone" type="tel" autocomplete="tel" required></label>
<label>Service<select id="service">@foreach (config('company.services') as $s)<option value="{{ $s }}">{{ __("site.services.$s") }}</option>@endforeach</select></label>
<label>Quartier<input id="area"></label>
<label class="f">Votre besoin<textarea id="need" rows="4"></textarea></label>
<label class="f">Photos<input id="photos" type="file" accept="image/*" multiple></label>
<div class="f"><button class="btn main">Demander un devis</button><p id="sent" role="status"></p></div>
</form>
