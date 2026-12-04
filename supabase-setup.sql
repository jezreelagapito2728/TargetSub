-- Run ONCE in the Supabase SQL Editor
BEGIN;

CREATE TABLE public.profiles (
  id uuid PRIMARY KEY REFERENCES auth.users(id) ON DELETE CASCADE,
  email text,
  firstname text NOT NULL DEFAULT '',
  lastname text NOT NULL DEFAULT '',
  address text NOT NULL DEFAULT '',
  image_url text,
  balance integer NOT NULL DEFAULT 1000 CHECK (balance >= 0),
  is_admin boolean NOT NULL DEFAULT false
);

CREATE TABLE public.orders (
  id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  user_id uuid NOT NULL REFERENCES public.profiles(id) ON DELETE CASCADE,
  name text NOT NULL,
  plan_name text NOT NULL,
  price integer NOT NULL,
  per text NOT NULL,
  created_at timestamptz NOT NULL DEFAULT now()
);

-- Create a profile automatically for every new user
CREATE FUNCTION public.handle_new_user() RETURNS trigger
LANGUAGE plpgsql SECURITY DEFINER SET search_path = '' AS $$
BEGIN
  INSERT INTO public.profiles (id, email, firstname, lastname, address)
  VALUES (new.id, new.email,
    coalesce(new.raw_user_meta_data->>'firstname', ''),
    coalesce(new.raw_user_meta_data->>'lastname', ''),
    coalesce(new.raw_user_meta_data->>'address', ''));
  RETURN new;
END $$;

CREATE TRIGGER on_auth_user_created AFTER INSERT ON auth.users
  FOR EACH ROW EXECUTE FUNCTION public.handle_new_user();

-- Users you already created (such as your test user)
INSERT INTO public.profiles (id, email) SELECT id, email FROM auth.users;

CREATE FUNCTION public.is_admin() RETURNS boolean
LANGUAGE sql STABLE SECURITY DEFINER SET search_path = '' AS $$
  SELECT coalesce((SELECT is_admin FROM public.profiles WHERE id = auth.uid()), false)
$$;

ALTER TABLE public.profiles ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.orders ENABLE ROW LEVEL SECURITY;

REVOKE ALL ON public.profiles, public.orders FROM anon, authenticated;
GRANT SELECT ON public.profiles, public.orders TO authenticated;
-- Users can never change their own balance or admin flag directly
GRANT UPDATE (firstname, lastname, address, image_url) ON public.profiles TO authenticated;

CREATE POLICY "read own profile or admin" ON public.profiles FOR SELECT TO authenticated
  USING (id = auth.uid() OR public.is_admin());
CREATE POLICY "update own profile or admin" ON public.profiles FOR UPDATE TO authenticated
  USING (id = auth.uid() OR public.is_admin())
  WITH CHECK (id = auth.uid() OR public.is_admin());
CREATE POLICY "read own orders or admin" ON public.orders FOR SELECT TO authenticated
  USING (user_id = auth.uid() OR public.is_admin());

-- Checkout: the price is read from the database, not from the browser
CREATE FUNCTION public.buy(p_type text, p_id integer) RETURNS integer
LANGUAGE plpgsql SECURITY DEFINER SET search_path = '' AS $$
DECLARE item record; new_balance integer;
BEGIN
  IF auth.uid() IS NULL THEN RAISE EXCEPTION 'Please log in'; END IF;
  IF p_type = 'plan' THEN
    SELECT "Name" AS name, "Plan" AS plan, "Price" AS price, "Per" AS per INTO item FROM public.plans WHERE id = p_id;
  ELSIF p_type = 'discount' THEN
    SELECT "Name" AS name, "Plan" AS plan, "Price" AS price, "Per" AS per INTO item FROM public.discounts WHERE id = p_id;
  ELSE
    RAISE EXCEPTION 'Unknown type';
  END IF;
  IF NOT FOUND THEN RAISE EXCEPTION 'Plan not found'; END IF;

  UPDATE public.profiles SET balance = balance - item.price
    WHERE id = auth.uid() AND balance >= item.price
    RETURNING balance INTO new_balance;
  IF NOT FOUND THEN RAISE EXCEPTION 'Not enough balance'; END IF;

  INSERT INTO public.orders (user_id, name, plan_name, price, per)
    VALUES (auth.uid(), item.name, item.plan, item.price, item.per);
  RETURN new_balance;
END $$;

-- Demo money only (no real payment)
CREATE FUNCTION public.add_demo_money(p_amount integer) RETURNS integer
LANGUAGE plpgsql SECURITY DEFINER SET search_path = '' AS $$
DECLARE new_balance integer;
BEGIN
  IF p_amount IS NULL OR p_amount < 1 OR p_amount > 10000 THEN
    RAISE EXCEPTION 'Enter an amount from 1 to 10000';
  END IF;
  UPDATE public.profiles SET balance = balance + p_amount WHERE id = auth.uid()
    RETURNING balance INTO new_balance;
  IF NOT FOUND THEN RAISE EXCEPTION 'Please log in'; END IF;
  RETURN new_balance;
END $$;

CREATE FUNCTION public.admin_delete_user(p_user uuid) RETURNS void
LANGUAGE plpgsql SECURITY DEFINER SET search_path = '' AS $$
BEGIN
  IF NOT public.is_admin() THEN RAISE EXCEPTION 'Admins only'; END IF;
  IF p_user = auth.uid() THEN RAISE EXCEPTION 'You cannot delete yourself'; END IF;
  DELETE FROM auth.users WHERE id = p_user;
END $$;

REVOKE EXECUTE ON FUNCTION public.buy(text, integer), public.add_demo_money(integer),
  public.admin_delete_user(uuid), public.handle_new_user() FROM public, anon;
GRANT EXECUTE ON FUNCTION public.buy(text, integer), public.add_demo_money(integer),
  public.admin_delete_user(uuid) TO authenticated;

-- Profile pictures
INSERT INTO storage.buckets (id, name, public) VALUES ('avatars', 'avatars', true);
CREATE POLICY "upload own avatar" ON storage.objects FOR INSERT TO authenticated
  WITH CHECK (bucket_id = 'avatars' AND (storage.foldername(name))[1] = auth.uid()::text);

COMMIT;
