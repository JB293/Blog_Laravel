<x-auth-layout title="inscription" :action='route("register")' submitMessage="Inscription">
  <x-input id="name" name="name" type="text" label="Nom utilisateur" />
  <x-input id="email" name="email" type="email" label="Adresse email" />
  <x-input id="password" name="password" type="password" label="Mot de passe" />
    <x-input id="password_confirmation" name="password_confirmation" type="password" label="Confirmation du mot de passe" />
</x-auth-layout>
