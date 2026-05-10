import { useAuthStore } from '@/stores/authstore.js'
import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import SignupView from '@/views/authentification/SignupView.vue'
import LoginView from '@/views/authentification/LoginView.vue'
import CommentsView from '@/views/comments/CommentsView.vue'
import CommentsPanelView from '@/views/panel/CommentPanelView.vue'
import ContactUs from '@/views/contact/ContactUs.vue'
import DashboardView from '@/views/panel/DashboardView.vue'
import UsersView from '@/views/panel/UsersView.vue'
import CategoryView from '@/views/panel/CategoryView.vue'
import ProfileView from '@/views/panel/ProfilePanelView.vue'
import VerifyEmailView from '@/views/authentification/VerifyEmailView.vue'
import ForgotPasswordView from '@/views/authentification/ForgotPasswordView.vue'
import ResetPasswordView from '@/views/authentification/ResetPasswordView.vue'
import NotFound from '@/views/NotFound.vue'
import LegalMentionsView from '@/views/privacy/LegalMentionsView.vue'
import AboutView from '@/views/about/AboutView.vue'

import CommentDetailView from '@/components/comments/CommentDetailView.vue'
import ContactSupport from '@/views/panel/ContactSupport.vue'
import PrivacyPolicyView from '@/views/privacy/PrivacyPolicyView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {
      path: '/signup',
      name: 'signup',
      component: SignupView,
      meta: {
        requiresGuest: true,
      },
    },
    {
      path: '/login',
      name: 'login',
      component: LoginView,
      meta: {
        requiresGuest: true,
      },
    },
    {
      path: '/comments',
      name: 'comments',
      component: CommentsView,
      meta: {
        requiresAuth: true,
      },
    },
    {
      path: '/comments/:id',
      name: 'comment-detail',
      component: CommentDetailView,
      meta: {
        requiresAuth: true,
      },
    },
    {
      path: '/about',
      name: 'about-YOWL',
      component: AboutView,
    },
    {
      path: '/contact',
      name: 'contact',
      component: ContactUs,
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: DashboardView,
      meta: {
        requiresAuth: true,
        requiresAdminOrModerator: true,
      },
    },
    {
      path: '/users-panel',
      name: 'userspanel',
      component: UsersView,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
      {
      path: '/contact-support',
      name: 'contactsupport',
      component: ContactSupport,
      meta: {
        requiresAuth: true,
        requiresAdminOrModerator: true,
      },
    },
    {
      path: '/comments-panel',
      name: 'commentspanel',
      component: CommentsPanelView,
      meta: {
        requiresAuth: true,
        requiresAdminOrModerator: true,
      },
    },
    {
      path: '/category-panel',
      name: 'categorypanel',
      component: CategoryView,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
    {
      path: '/profile-admin',
      name: 'profileadmin',
      component: ProfileView,
      meta: {
        requiresAuth: true,
        requiresAdminOrModerator: true,
      },
    },
    {
      path: '/verify-email',
      name: 'verify-email',
      component: VerifyEmailView,
    },
    {
      path: '/forgot-password',
      name: 'forgot-password',
      component: ForgotPasswordView,
    },
    {
      path: '/reset-password',
      name: 'reset-password',
      component: ResetPasswordView,
    },

    {
      path: '/:catchAll(.*)',
      name: 'NotFound',
      component: NotFound,
    },

    {
      path: '/legal-mentions',
      name: 'legal-mention',
      component: LegalMentionsView,
    },

    {
      path: '/confidentiality-policy',
      name: 'confidentiality-policy',
      component: PrivacyPolicyView,
    },
  ],
})

router.beforeEach((to, from, next) => {
  const auth = useAuthStore()
  const requiresAuth = to.meta.requiresAuth
  const requiresAdmin = to.meta.requiresAdmin
  const requiresAdminOrModerator = to.meta.requiresAdminOrModerator

  if (to.meta.requiresGuest && auth.isAuthenticated) {
    return next('/')
  }

  if (requiresAuth && !auth.isAuthenticated) {
    return next('/login')
  }

  if (requiresAdmin && !auth.isAdmin) {
    return next('/')
  }

  if (requiresAdminOrModerator && !auth.isAdminOrModerator) {
    return next('/')
  }

  next()
})

export default router
